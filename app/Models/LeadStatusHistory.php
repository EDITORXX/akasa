<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * LeadStatusHistory Model
 * 
 * Maps to the existing 'lead_status_history' table in the database.
 * This table tracks status changes for leads (customers).
 * 
 * Table: lead_status_history
 * Primary Key: id
 * 
 * Relationships:
 * - customer(): BelongsTo Customer
 * - createdBy(): BelongsTo User (who created this status entry)
 */
class LeadStatusHistory extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Using existing table name exactly as it is in the database.
     */
    protected $table = 'lead_status_history';

    /**
     * The attributes that are mass assignable.
     * These fields can be filled when creating a status history entry.
     */
    protected $fillable = [
        'customer_id',
        'status',
        'notes',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Indicates if the model should be timestamped.
     * Only created_at is used, updated_at is not needed.
     */
    public $timestamps = false;

    /**
     * Get the customer this status history belongs to.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the user who created this status entry.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

