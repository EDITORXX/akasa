<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DashboardLayoutAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'layout_id',
        'user_id',
        'role',
    ];

    /**
     * Get the layout.
     */
    public function layout()
    {
        return $this->belongsTo(DashboardLayout::class);
    }

    /**
     * Get the user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
