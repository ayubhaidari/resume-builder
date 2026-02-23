<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminResumeController extends Controller
{
    public function index(Request $request)
    {
        $query = Resume::with('user')->latest();
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('template', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'public') {
                $query->where('is_public', true);
            } elseif ($request->status === 'private') {
                $query->where('is_public', false);
            }
        }
        
        // Filter by template
        if ($request->has('template')) {
            $query->where('template', $request->template);
        }
        
        $resumes = $query->paginate(15);
        
        // Statistics
        $totalResumes = Resume::count();
        $publicCount = Resume::where('is_public', true)->count();
        $privateCount = Resume::where('is_public', false)->count();
        $usersWithResumes = User::has('resumes')->count();
        
        return view('admin.resumes.index', compact(
            'resumes', 
            'totalResumes',
            'publicCount',
            'privateCount',
            'usersWithResumes'
        ));
    }
    
    public function show(Resume $resume)
    {
        $content = $this->getResumeContent($resume);
        return view('admin.resumes.show', compact('resume', 'content'));
    }
    
    public function toggleVisibility(Resume $resume)
    {
        $resume->update(['is_public' => !$resume->is_public]);
        
        return back()->with('success', 
            'Resume visibility updated to ' . ($resume->is_public ? 'Public' : 'Private')
        );
    }
    
    public function export(Resume $resume)
    {
        // Use your existing export logic or create a simplified version
        return app(ResumeController::class)->exportPdf($resume);
    }
    
    public function destroy(Resume $resume)
    {
        $content = $this->getResumeContent($resume);
        $resumeName = $content['header']['fullname'] ?? 'Untitled Resume';
        $resume->delete();
        
        return redirect()->route('admin.resumes.index')
            ->with('success', "Resume '{$resumeName}' deleted successfully.");
    }
    
    /**
     * Helper method to safely get resume content
     */
    private function getResumeContent(Resume $resume): array
    {
        $content = $resume->content;
        
        if (is_string($content)) {
            $decoded = json_decode($content, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return is_array($content) ? $content : [];
    }
}