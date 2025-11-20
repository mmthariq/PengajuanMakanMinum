<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'head_id'];

    /**
     * Relasi: Satu Department memiliki banyak User.
     * (Satu Department 'hasMany' User).
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relasi: Satu Department dipimpin oleh satu User.
     * (Satu Department 'belongsTo' satu User sebagai Head).
     */
    public function head()
    {
        // Kita beritahu Laravel bahwa foreign key-nya adalah 'head_id'
        return $this->belongsTo(User::class, 'head_id');
    }

    /**
     * Relasi: Satu Department bisa memiliki banyak Submission.
     * (Satu Department 'hasMany' Submission).
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Relasi: Satu Department bisa memiliki banyak data Budget (misal per periode).
     * (Satu Department 'hasMany' Budget).
     */
    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }
}
