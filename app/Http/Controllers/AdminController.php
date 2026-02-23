<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $yesterday = now()->subDay()->startOfDay();
        
        // Basic counts
        $totalUsers = User::count();
        $totalResumes = Resume::count();
        $adminCount = User::where('role', 'admin')->count();
        $publicResumes = Resume::where('is_public', true)->count();
        
        // Today's statistics
        $newUsersToday = User::whereDate('created_at', $today)->count();
        $newResumesToday = Resume::whereDate('created_at', $today)->count();
        $totalResumesToday = Resume::whereDate('created_at', $today)->count();
        
        // Yesterday's resumes for growth calculation
        $resumesYesterday = Resume::whereDate('created_at', $yesterday)->count();
        $resumeGrowth = $resumesYesterday > 0 
            ? round((($totalResumesToday - $resumesYesterday) / $resumesYesterday) * 100, 1)
            : 100;
        
        // Percentages
        $adminPercentage = $totalUsers > 0 ? round(($adminCount / $totalUsers) * 100, 1) : 0;
        $publicPercentage = $totalResumes > 0 ? round(($publicResumes / $totalResumes) * 100, 1) : 0;
        
        // User resume statistics
        $usersWithResumes = User::has('resumes')->count();
        $resumeUserPercentage = $totalUsers > 0 ? round(($usersWithResumes / $totalUsers) * 100, 1) : 0;
        
        // Average resumes per user
        $avgResumesPerUser = $usersWithResumes > 0 
            ? round($totalResumes / $usersWithResumes, 1) 
            : 0;
        
        // Max resumes by a single user
        $maxResumesPerUser = User::withCount('resumes')
            ->orderBy('resumes_count', 'desc')
            ->first()
            ->resumes_count ?? 0;
        
        // Recent data
        $recentUsers = User::latest()->take(5)->get();
        $recentResumes = Resume::with('user')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalResumes',
            'adminCount',
            'publicResumes',
            'newUsersToday',
            'newResumesToday',
            'totalResumesToday',
            'resumeGrowth',
            'adminPercentage',
            'publicPercentage',
            'usersWithResumes',
            'resumeUserPercentage',
            'avgResumesPerUser',
            'maxResumesPerUser',
            'recentUsers',
            'recentResumes'
        ));
    }
}