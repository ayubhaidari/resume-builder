<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resume;

class UserDashboardController extends Controller
{
    public function index()
    {
        $resumes = auth()->user()->resumes()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        // Handle sorting
        $sort = request('sort', 'newest');
        switch($sort) {
            case 'oldest':
                $resumes = auth()->user()->resumes()
                    ->orderBy('created_at', 'asc')
                    ->paginate(12);
                break;
            case 'name':
                $resumes = auth()->user()->resumes()
                    ->get()
                    ->sortBy(function($resume) {
                        $data = json_decode($resume->content, true);
                        return $data['header']['fullname'] ?? 'Untitled Resume';
                    })
                    ->paginate(12);
                break;
            case 'template':
                $resumes = auth()->user()->resumes()
                    ->orderBy('template')
                    ->paginate(12);
                break;
        }
        
        return view('dashboard', compact('resumes'));
    }
}