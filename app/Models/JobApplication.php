<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use HasFactory;

    public const STATUSES = ['new', 'reviewing', 'interview', 'rejected'];

    protected $fillable = [
        'job_id',
        'name',
        'email',
        'phone',
        'cover_note',
        'cv_path',
        'cv_name',
        'status',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }
}