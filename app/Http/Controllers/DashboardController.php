<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard yang dinamis berdasarkan peran user.
     */
    public function index()
    {
        $user = Auth::user();

        // --- Logika untuk Admin ---
        if (Gate::allows('is-admin')) {
            $stats['totalSubmissions'] = Submission::count();
            $stats['pendingSubmissions'] = Submission::where('status_id', 1)->count();
            $stats['approvedSubmissions'] = Submission::where('status_id', 2)->count();
            $stats['totalUsers'] = User::count();
            
            return view('admin.dashboard', ['stats' => $stats]);
        }

        // --- Logika untuk Kepala Departemen ---
        if (Gate::allows('is-dept-head')) {
            $departmentId = $user->department_id;
            $pendingApprovals = Submission::where('department_id', $departmentId)
                                          ->where('status_id', 1) // Status 'Pending'
                                          ->with('user')
                                          ->latest()
                                          ->get();
            
            return view('kepala.dashboard', ['pendingApprovals' => $pendingApprovals]);
        }
        
        // --- Logika untuk Pegawai ---
        if (Gate::allows('is-pegawai')) {
            $recentSubmissions = Submission::where('user_id', $user->id)
                                           ->with('status')
                                           ->latest()
                                           ->take(5)
                                           ->get();

            return view('pegawai.dashboard', ['recentSubmissions' => $recentSubmissions]);
        }

        // --- PERBAIKAN ---
        // Fallback jika user tidak memiliki peran yang valid.
        // Logout user dan redirect ke halaman login dengan pesan error.
        Auth::logout();

        return redirect('/login')->with('error', 'Akun Anda tidak memiliki peran yang valid. Silakan hubungi administrator.');
    }
}

