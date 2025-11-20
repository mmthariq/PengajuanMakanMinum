<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// File: app/Models/SubmissionStatus.php
class SubmissionStatus extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'status_id');
    }
}

// File: app/Models/Document.php
class Document extends Model
{
    use HasFactory;
    protected $fillable = ['submission_id', 'file_path', 'document_type'];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}

// File: app/Models/Budget.php
class Budget extends Model
{
    use HasFactory;
    protected $fillable = ['department_id', 'period', 'allocated_amount', 'used_amount'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
