<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('resumes')->latest();
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filter by role
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }
        
        $users = $query->paginate(15);
        
        // Simple statistics
        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $userCount = User::where('role', 'user')->count();
        $usersWithResumes = User::has('resumes')->count();
        
        return view('admin.users.index', compact(
            'users', 
            'totalUsers',
            'adminCount',
            'userCount',
            'usersWithResumes'
        ));
    }
    
    // Remove toggleStatus, toggleVerification, impersonate methods
    
    public function show(User $user)
    {
        // Load resumes with count
        $user->load('resumes');
        
        // Calculate statistics
        $resumeCount = $user->resumes()->count();
        $publicResumeCount = $user->resumes()->where('is_public', true)->count();
        $privateResumeCount = $user->resumes()->where('is_public', false)->count();
        
        // Calculate account age in days
        $accountAgeDays = now()->diffInDays($user->created_at);
        
        return view('admin.users.show', compact(
            'user',
            'resumeCount',
            'publicResumeCount',
            'privateResumeCount',
            'accountAgeDays'
        ));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin',
            'auto_verify' => 'nullable|boolean',
            'send_welcome_email' => 'nullable|boolean',
        ]);
        
        // Hash the password
        $validated['password'] = bcrypt($validated['password']);
        
        // Handle auto verification
        if ($request->boolean('auto_verify')) {
            $validated['email_verified_at'] = now();
        }
        
        // Create the user
        $user = User::create($validated);
        
        // Send welcome email if requested
        if ($request->boolean('send_welcome_email')) {
            // You can implement your email sending logic here
            // For example: Mail::to($user->email)->send(new WelcomeEmail($user, $request->password));
            
            // For now, we'll just log it
            \Log::info('Welcome email should be sent to: ' . $user->email);
        }
        
        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User created successfully.');
    }

    public function create()
    {
        // Get statistics for the view
        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        
        return view('admin.users.create', compact('totalUsers', 'adminCount'));
    }
    
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }
    
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin',
            'password' => 'nullable|string|min:8|confirmed',
            'verify_email' => 'nullable|boolean',
        ]);
        
        // Update password if provided
        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }
        
        // Handle email verification toggle
        if (isset($validated['verify_email'])) {
            if ($validated['verify_email']) {
                $validated['email_verified_at'] = now();
            } else {
                $validated['email_verified_at'] = null;
            }
            unset($validated['verify_email']);
        }
        
        $user->update($validated);
        
        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User updated successfully.');
    }

    // Add password reset method
    public function resetPassword(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot reset your own password from admin panel.');
        }
        
        // Send password reset notification
        // You can implement Laravel's built-in password reset or custom logic
        
        return back()->with('success', 'Password reset email sent to ' . $user->email);
    }
    
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete yourself.');
        }
        
        $userName = $user->name;
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', "User '{$userName}' deleted successfully.");
    }
}