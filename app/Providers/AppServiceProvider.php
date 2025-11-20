<?php

namespace App\Providers;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Gate untuk mengecek apakah user adalah Admin
        // Gate ini akan return true jika nama role user adalah 'Admin'
        Gate::define('is-admin', function (User $user) {
            // Kita menggunakan relasi 'role' yang sudah didefinisikan di model User
            return $user->role->name === 'Admin';
        });

        // Gate untuk mengecek apakah user adalah Kepala Departemen
        Gate::define('is-dept-head', function (User $user) {
            return $user->role->name === 'Kepala Departemen';
        });

        // Gate untuk mengecek apakah user adalah Pegawai biasa
        Gate::define('is-pegawai', function (User $user) {
            return $user->role->name === 'Pegawai';
        });

        /**
         * Contoh Gate yang lebih kompleks dengan parameter.
         * Gate ini mengecek apakah seorang user (Kepala Dept) boleh menyetujui
         * sebuah pengajuan (Submission) tertentu.
         *
         * Aturannya: User harus seorang Kepala Departemen DAN pengajuan tersebut
         * berasal dari departemen yang sama dengan departemen si user.
         */
        Gate::define('approve-submission', function (User $user, Submission $submission) {
            return $user->role->name === 'Kepala Departemen' &&
                   $user->department_id === $submission->department_id;
        });
    }
}
