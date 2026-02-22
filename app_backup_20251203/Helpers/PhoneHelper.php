<?php

namespace App\Helpers;

/**
 * Phone Helper Class
 * 
 * Provides utility functions for phone number handling.
 * Used for duplicate detection and phone number normalization.
 */
class PhoneHelper
{
    /**
     * Normalize phone number for duplicate detection.
     * 
     * Removes spaces, dashes, parentheses, and plus signs.
     * Keeps only digits.
     * 
     * Example:
     * "+91 98765-43210" becomes "919876543210"
     * "(987) 654-3210" becomes "9876543210"
     * 
     * @param string|null $phone The phone number to normalize
     * @return string The normalized phone number (digits only)
     */
    public static function normalize($phone)
    {
        if (empty($phone)) {
            return '';
        }

        // Remove spaces, dashes, parentheses, plus signs
        $normalized = preg_replace('/[\s\-\(\)\+]/', '', $phone);
        
        // Keep only digits
        $normalized = preg_replace('/[^0-9]/', '', $normalized);
        
        return $normalized;
    }

    /**
     * Mask phone number for display based on role settings.
     * 
     * Format: First 2 digits + xxxxx + Last 3 digits
     * Example: 9876543210 -> 98xxxxx210
     * 
     * @param string $phone The phone number to mask
     * @param bool $showFull Whether to show full number
     * @return string The masked or full phone number
     */
    public static function mask($phone, $showFull = true)
    {
        if (empty($phone)) {
            return '';
        }

        if ($showFull) {
            return $phone;
        }

        // Normalize phone (remove spaces, dashes, etc.)
        $normalized = self::normalize($phone);
        $length = strlen($normalized);

        if ($length <= 1) {
            // Single digit or empty, mask completely
            return str_repeat('x', max(1, $length));
        }

        if ($length <= 5) {
            // Too short numbers - mask completely to prevent digit leakage
            // For very short numbers (2-5 digits), showing last digit would leak too much information
            return str_repeat('x', $length);
        }

        if ($length < 10) {
            // For numbers less than 10 digits, ensure proper masking without overlap
            // Calculate first and last so they don't overlap: first + middle + last = length
            // Strategy: Show first 2 (if possible), last 3 (if possible), rest as x's
            // Ensure first + last <= length to prevent overlap
            
            $firstLength = min(2, max(1, floor($length / 3))); // At least 1, at most 2
            $lastLength = min(3, max(1, $length - $firstLength - 1)); // At least 1, ensure space for at least 1 middle char
            $middleLength = $length - $firstLength - $lastLength; // Remaining chars as x's
            
            // If middle is 0 or negative, adjust first/last
            if ($middleLength <= 0) {
                $lastLength = min(3, floor($length / 2));
                $firstLength = max(1, $length - $lastLength - 1);
                $middleLength = $length - $firstLength - $lastLength;
            }
            
            $first = substr($normalized, 0, $firstLength);
            $last = substr($normalized, -$lastLength);
            $middle = str_repeat('x', $middleLength);
            
            return $first . $middle . $last;
        }

        // Standard format: 98xxxxx210 (first 2 + xxxxx + last 3)
        $first = substr($normalized, 0, 2);
        $last = substr($normalized, -3);
        $middle = str_repeat('x', $length - 5);

        return $first . $middle . $last;
    }

    /**
     * Format phone number for display.
     * 
     * Formats 10-digit numbers as: (XXX) XXX-XXXX
     * 
     * @param string $phone The phone number to format
     * @return string The formatted phone number
     */
    public static function format($phone)
    {
        if (empty($phone)) {
            return '';
        }

        $normalized = self::normalize($phone);
        
        // Format 10-digit numbers
        if (strlen($normalized) === 10) {
            return '(' . substr($normalized, 0, 3) . ') ' . substr($normalized, 3, 3) . '-' . substr($normalized, 6);
        }

        return $phone;
    }
}

