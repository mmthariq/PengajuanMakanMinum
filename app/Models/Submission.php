<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'event_date',
        'event_type',
        'participant_count',
        'status_id',
        'rejection_note',
        'approved_by_id',
        'approved_at',
    ];

    /**
     * Relasi: Sebuah Submission dibuat oleh satu User.
     * (Satu Submission 'belongsTo' satu User).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: Sebuah Submission disetujui oleh satu User (Approver).
     * (Satu Submission 'belongsTo' satu User sebagai Approver).
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    /**
     * Relasi: Sebuah Submission berasal dari satu Department.
     * (Satu Submission 'belongsTo' satu Department).
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Relasi: Sebuah Submission memiliki satu Status.
     * (Satu Submission 'belongsTo' satu SubmissionStatus).
     */
    public function status()
    {
        return $this->belongsTo(SubmissionStatus::class, 'status_id');
    }

    /**
     * Relasi: Sebuah Submission bisa memiliki banyak Document.
     * (Satu Submission 'hasMany' Document).
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
