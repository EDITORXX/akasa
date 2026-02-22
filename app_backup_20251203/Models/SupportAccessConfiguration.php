<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * Support Access Configuration Model
 * 
 * Manages time-bound technical support access configuration.
 */
class SupportAccessConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_enabled',
        'start_date',
        'end_date',
        'allowed_modules',
        'notes',
        'enabled_by',
        'enabled_at',
        'disabled_by',
        'disabled_at',
        'status',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'allowed_modules' => 'array',
        'enabled_at' => 'datetime',
        'disabled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the admin who enabled support access.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function enabledBy()
    {
        return $this->belongsTo(User::class, 'enabled_by');
    }

    /**
     * Get the admin who disabled support access.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function disabledBy()
    {
        return $this->belongsTo(User::class, 'disabled_by');
    }

    /**
     * Check if support access is currently active.
     * 
     * @return bool
     */
    public function isActive(): bool
    {
        if (!$this->is_enabled) {
            return false;
        }

        $now = Carbon::now()->startOfDay();

        // Check if start date has arrived
        if ($this->start_date && $now->lt($this->start_date)) {
            return false;
        }

        // Check if end date has passed
        if ($this->end_date && $now->gt($this->end_date)) {
            return false;
        }

        return true;
    }

    /**
     * Get remaining days for support access.
     * 
     * @return int|null
     */
    public function getRemainingDays(): ?int
    {
        if (!$this->is_enabled || !$this->end_date) {
            return null;
        }

        $now = Carbon::now()->startOfDay();
        $endDate = Carbon::parse($this->end_date)->startOfDay();

        if ($now->gt($endDate)) {
            return 0; // Expired
        }

        return $now->diffInDays($endDate);
    }

    /**
     * Get days until start (if future start date).
     * 
     * @return int|null
     */
    public function getDaysUntilStart(): ?int
    {
        if (!$this->start_date) {
            return null;
        }

        $now = Carbon::now()->startOfDay();
        $startDate = Carbon::parse($this->start_date)->startOfDay();

        if ($now->gte($startDate)) {
            return null; // Already started
        }

        return $now->diffInDays($startDate);
    }

    /**
     * Auto-update status based on dates.
     * 
     * @return void
     */
    public function updateStatus(): void
    {
        if (!$this->is_enabled) {
            $this->status = 'disabled';
            $this->save();
            return;
        }

        $now = Carbon::now()->startOfDay();

        if ($this->end_date && $now->gt($this->end_date)) {
            $this->status = 'expired';
            $this->is_enabled = false;
            $this->disabled_at = now();
            $this->save();
        } elseif ($this->isActive()) {
            $this->status = 'active';
            $this->save();
        }
    }

    /**
     * Scope to get active configurations.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_enabled', true)
            ->where('status', 'active');
    }

    /**
     * Scope to get expired configurations.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }
}

