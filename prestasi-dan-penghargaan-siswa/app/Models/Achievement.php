<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achievement extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'approved', 'revision', 'rejected'];
    public const CATEGORIES = ['akademik', 'olahraga', 'seni', 'bahasa', 'lainnya'];
    public const LEVELS = ['sekolah', 'kota', 'provinsi', 'nasional', 'internasional'];

    protected $fillable = [
        'student_id',
        'title',
        'organizer',
        'category',
        'level',
        'award',
        'achieved_at',
        'status',
        'notes',
        'review_notes',
        'rejection_reason',
        'certificate_path',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'achieved_at' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
