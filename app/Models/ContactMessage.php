<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'company',
        'interest',
        'message',
        'project_id',
        'ip_address',
        'user_agent',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}