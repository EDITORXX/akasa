<?php

namespace App\Services;

use App\Models\Customer;
use App\Helpers\PhoneHelper;
use Illuminate\Support\Facades\DB;

/**
 * Duplicate Detection Service
 * 
 * Handles comprehensive duplicate detection for leads with scoring system.
 * Implements primary (phone) and secondary (name+email, name+locality) matching.
 */
class DuplicateDetectionService
{
    /**
     * Detect duplicates for a lead.
     * 
     * @param array $data Lead data
     * @param int|null $excludeId Lead ID to exclude from check
     * @return array ['duplicate_id' => int|null, 'confidence' => string, 'matches' => array, 'match_details' => string]
     */
    public function detect(array $data, ?int $excludeId = null): array
    {
        $phoneNormalized = PhoneHelper::normalize($data['client_contact_number'] ?? '');
        $clientName = $this->normalizeName($data['client_name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $locality = strtolower(trim($data['preferred_locality'] ?? $data['current_living_city'] ?? ''));
        
        $matches = [];
        
        // Primary Match: Phone Number (High Confidence)
        if (!empty($phoneNormalized)) {
            $phoneMatch = $this->findByPhone($phoneNormalized, $excludeId);
            if ($phoneMatch) {
                $matches[] = [
                    'lead' => $phoneMatch,
                    'type' => 'phone',
                    'confidence' => 'high',
                    'score' => 100,
                ];
            }
        }
        
        // Secondary Match: Name + Email (Medium Confidence)
        if (!empty($clientName) && !empty($email)) {
            $nameEmailMatch = $this->findByNameAndEmail($clientName, $email, $excludeId);
            if ($nameEmailMatch) {
                $matches[] = [
                    'lead' => $nameEmailMatch,
                    'type' => 'name_email',
                    'confidence' => 'medium',
                    'score' => 70,
                ];
            }
        }
        
        // Tertiary Match: Name + Locality + Budget (Low Confidence)
        if (!empty($clientName) && !empty($locality) && isset($data['client_budget'])) {
            $nameLocalityMatch = $this->findByNameLocalityBudget($clientName, $locality, $data['client_budget'], $excludeId);
            if ($nameLocalityMatch) {
                $matches[] = [
                    'lead' => $nameLocalityMatch,
                    'type' => 'name_locality_budget',
                    'confidence' => 'low',
                    'score' => 40,
                ];
            }
        }
        
        // Fuzzy Match: Name Similarity (Very Low Confidence)
        if (!empty($clientName) && count($matches) === 0) {
            $fuzzyMatch = $this->findFuzzyNameMatch($clientName, $excludeId);
            if ($fuzzyMatch) {
                $matches[] = [
                    'lead' => $fuzzyMatch,
                    'type' => 'fuzzy_name',
                    'confidence' => 'low',
                    'score' => 20,
                ];
            }
        }
        
        // Determine best match
        if (count($matches) > 0) {
            // Sort by score descending
            usort($matches, function($a, $b) {
                return $b['score'] - $a['score'];
            });
            
            $bestMatch = $matches[0];
            
            return [
                'duplicate_id' => $bestMatch['lead']->id,
                'confidence' => $bestMatch['confidence'],
                'matches' => $matches,
                'match_details' => json_encode([
                    'matched_type' => $bestMatch['type'],
                    'matched_score' => $bestMatch['score'],
                    'all_matches' => array_map(function($m) {
                        return [
                            'id' => $m['lead']->id,
                            'type' => $m['type'],
                            'confidence' => $m['confidence'],
                        ];
                    }, $matches),
                ]),
            ];
        }
        
        return [
            'duplicate_id' => null,
            'confidence' => null,
            'matches' => [],
            'match_details' => null,
        ];
    }
    
    /**
     * Find duplicate by phone number.
     * 
     * @param string $phoneNormalized Normalized phone number
     * @param int|null $excludeId Lead ID to exclude
     * @return Customer|null
     */
    protected function findByPhone(string $phoneNormalized, ?int $excludeId = null): ?Customer
    {
        $query = Customer::where('phone_normalized', $phoneNormalized)
            ->where('is_duplicate', false)
            ->where('is_false_positive', false);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->orderBy('created_at', 'asc')->first();
    }
    
    /**
     * Find duplicate by name and email.
     * 
     * @param string $name Normalized name
     * @param string $email Email address
     * @param int|null $excludeId Lead ID to exclude
     * @return Customer|null
     */
    protected function findByNameAndEmail(string $name, string $email, ?int $excludeId = null): ?Customer
    {
        $query = Customer::where('email', $email)
            ->whereRaw('LOWER(TRIM(client_name)) = ?', [strtolower(trim($name))])
            ->where('is_duplicate', false)
            ->where('is_false_positive', false);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        // Check recency (within 90 days)
        $query->where('created_at', '>=', now()->subDays(90));
        
        return $query->orderBy('created_at', 'asc')->first();
    }
    
    /**
     * Find duplicate by name, locality, and budget.
     * 
     * @param string $name Normalized name
     * @param string $locality Locality
     * @param float $budget Budget amount
     * @param int|null $excludeId Lead ID to exclude
     * @return Customer|null
     */
    protected function findByNameLocalityBudget(string $name, string $locality, float $budget, ?int $excludeId = null): ?Customer
    {
        $query = Customer::whereRaw('LOWER(TRIM(client_name)) = ?', [strtolower(trim($name))])
            ->where(function($q) use ($locality) {
                $q->whereRaw('LOWER(preferred_locality) = ?', [strtolower($locality)])
                  ->orWhereRaw('LOWER(current_living_city) = ?', [strtolower($locality)]);
            })
            ->where(function($q) use ($budget) {
                // Budget within 20% range
                $q->whereBetween('client_budget', [$budget * 0.8, $budget * 1.2])
                  ->orWhereBetween('budget_min', [$budget * 0.8, $budget * 1.2])
                  ->orWhereBetween('budget_max', [$budget * 0.8, $budget * 1.2]);
            })
            ->where('is_duplicate', false)
            ->where('is_false_positive', false);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        // Check recency (within 90 days)
        $query->where('created_at', '>=', now()->subDays(90));
        
        return $query->orderBy('created_at', 'asc')->first();
    }
    
    /**
     * Find fuzzy name match (similar names).
     * 
     * @param string $name Normalized name
     * @param int|null $excludeId Lead ID to exclude
     * @return Customer|null
     */
    protected function findFuzzyNameMatch(string $name, ?int $excludeId = null): ?Customer
    {
        // Simple similarity check (can be enhanced with Levenshtein distance)
        $query = Customer::whereRaw('SOUNDEX(TRIM(client_name)) = SOUNDEX(?)', [trim($name)])
            ->where('is_duplicate', false)
            ->where('is_false_positive', false);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        // Very recent only (within 30 days)
        $query->where('created_at', '>=', now()->subDays(30));
        
        return $query->orderBy('created_at', 'desc')->first();
    }
    
    /**
     * Normalize name for comparison.
     * 
     * @param string $name
     * @return string
     */
    protected function normalizeName(string $name): string
    {
        // Remove extra spaces, convert to lowercase
        $normalized = preg_replace('/\s+/', ' ', trim($name));
        return strtolower($normalized);
    }
    
    /**
     * Mark as false positive duplicate.
     * 
     * @param int $leadId Lead ID
     * @return void
     */
    public function markAsFalsePositive(int $leadId): void
    {
        Customer::where('id', $leadId)->update([
            'is_false_positive' => true,
            'is_duplicate' => false,
            'duplicate_of_lead_id' => null,
        ]);
    }
}

