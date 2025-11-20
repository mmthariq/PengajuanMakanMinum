<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'password',
        'department_id',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relasi: Seorang User pasti memiliki satu Role.
     * (Satu User 'belongsTo' satu Role).
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Relasi: Seorang User pasti tergabung dalam satu Department.
     * (Satu User 'belongsTo' satu Department).
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Relasi: Seorang User bisa membuat banyak Submission.
     * (Satu User 'hasMany' Submission).
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'user_id');
    }

    /**
     * Relasi: Seorang User (sebagai atasan) bisa menyetujui banyak Submission.
     * (Satu User 'hasMany' Submission via approved_by_id).
     */
    public function submissionsApproved()
    {
        return $this->hasMany(Submission::class, 'approved_by_id');
    }
}
