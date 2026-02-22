<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportExecution extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'executed_by',
        'filters_used',
        'format',
        'file_path',
        'record_count',
        'status',
        'error_message',
        'completed_at',
    ];

    protected $casts = [
        'filters_used' => 'array',
        'record_count' => 'integer',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the report this execution belongs to.
     */
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Get the user who executed this report.
     */
    public function executor()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }
}
