<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resume;
use PDF;

class ResumeController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        $resumeCount = $user->resumes()->count();
        $remaining = 4 - $resumeCount;
        
        if ($resumeCount >= 4) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'You have reached the maximum limit of 4 resumes. Please delete an existing resume to create a new one.');
        }
        
        $templates = ['classic', 'modern', 'professional', 'creative'];
        return view('resumes.create', compact('templates', 'remaining'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'template' => 'required|string',
            'header.fullname' => 'required|string|max:255',
            'header.role' => 'required|string|max:255',
        ]);

        $user = auth()->user();

        /**
         * RULE: Max 4 resumes per user (Template Rotation)
         */
        if ($user->resumes()->count() >= 4) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'You can create a maximum of 4 resumes. Please delete an existing resume to create a new one.');
        }

        // Build content in the exact structure you want
        $content = [
            'header' => [
                'fullname' => $request->input('header.fullname', ''),
                'role' => $request->input('header.role', ''),
                'email' => $request->input('header.email', ''),
                'phone' => $request->input('header.phone', ''),
                'linkedin' => $request->input('header.linkedin', ''),
                'summary' => $request->input('header.summary', ''),
            ]
        ];

        // Add experience if exists
        if ($request->has('experience')) {
            $experience = [];
            foreach ($request->input('experience', []) as $exp) {
                if (!empty($exp['company']) || !empty($exp['role'])) {
                    $experience[] = [
                        'company' => $exp['company'] ?? '',
                        'role' => $exp['role'] ?? '',
                        'duration' => $exp['duration'] ?? '',
                        'location' => $exp['location'] ?? '',
                        'description' => $exp['description'] ?? '',
                    ];
                }
            }
            if (!empty($experience)) {
                $content['experience'] = $experience;
            }
        }

        // Add education if exists
        if ($request->has('education')) {
            $education = [];
            foreach ($request->input('education', []) as $edu) {
                if (!empty($edu['school']) || !empty($edu['degree'])) {
                    $education[] = [
                        'school' => $edu['school'] ?? '',
                        'degree' => $edu['degree'] ?? '',
                        'duration' => $edu['duration'] ?? '',
                        'grade' => $edu['grade'] ?? '',
                    ];
                }
            }
            if (!empty($education)) {
                $content['education'] = $education;
            }
        }

        // Add projects if exists
        if ($request->has('projects')) {
            $projects = [];
            foreach ($request->input('projects', []) as $proj) {
                if (!empty($proj['name'])) {
                    $projects[] = [
                        'name' => $proj['name'] ?? '',
                        'description' => $proj['description'] ?? '',
                        'technologies' => $proj['technologies'] ?? '',
                    ];
                }
            }
            if (!empty($projects)) {
                $content['projects'] = $projects;
            }
        }

        // Add skills if exists
        if ($request->has('skills')) {
            $skills = [];
            foreach ($request->input('skills', []) as $skill) {
                if (!empty($skill['name'])) {
                    $skills[] = [
                        'name' => $skill['name'] ?? '',
                        'level' => $skill['level'] ?? '',
                    ];
                }
            }
            if (!empty($skills)) {
                $content['skills'] = $skills;
            }
        }

        // Add languages if exists
        if ($request->has('languages')) {
            $languages = [];
            foreach ($request->input('languages', []) as $lang) {
                if (!empty($lang['name'])) {
                    $languages[] = [
                        'name' => $lang['name'] ?? '',
                        'proficiency' => $lang['proficiency'] ?? '',
                    ];
                }
            }
            if (!empty($languages)) {
                $content['languages'] = $languages;
            }
        }

        // Add achievements if exists
        if ($request->has('achievements')) {
            $achievements = [];
            foreach ($request->input('achievements', []) as $ach) {
                if (!empty($ach['title'])) {
                    $achievements[] = [
                        'title' => $ach['title'] ?? '',
                        'description' => $ach['description'] ?? '',
                    ];
                }
            }
            if (!empty($achievements)) {
                $content['achievements'] = $achievements;
            }
        }

        // Add references if exists
        if ($request->has('references')) {
            $references = [];
            foreach ($request->input('references', []) as $ref) {
                if (!empty($ref['name'])) {
                    $references[] = [
                        'name' => $ref['name'] ?? '',
                        'position' => $ref['position'] ?? '',
                        'company' => $ref['company'] ?? '',
                        'email' => $ref['email'] ?? '',
                        'phone' => $ref['phone'] ?? '',
                    ];
                }
            }
            if (!empty($references)) {
                $content['references'] = $references;
            }
        }

        // Debug: Log the content structure
        \Log::info('Saving resume content:', $content);

        $resume = Resume::create([
            'user_id'   => $user->id,
            'template'  => $request->template,
            'is_public' => $request->boolean('is_public'),
            'content'   => json_encode($content, JSON_PRETTY_PRINT),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Resume created successfully!')
            ->with('info', 'You can create ' . (3 - $user->resumes()->count()) . ' more resumes.');
    }

    public function edit(Resume $resume)
    {
        if ($resume->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $resumeData = $resume->content;
        if (is_string($resumeData)) {
            $resumeData = json_decode($resumeData, true) ?? [];
        }
        
        // Ensure header fields exist
        if (!isset($resumeData['header'])) {
            $resumeData['header'] = [];
        }
        if (!isset($resumeData['header']['role'])) {
            $resumeData['header']['role'] = '';
        }
        if (!isset($resumeData['header']['fullname'])) {
            $resumeData['header']['fullname'] = '';
        }

        return view('resumes.edit', [
            'resume'     => $resume,
            'resumeData' => $resumeData,
            'templates'  => ['classic', 'modern', 'professional', 'creative'],
        ]);
    }

    public function update(Request $request, Resume $resume)
    {
        if ($resume->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'template' => 'required|string',
            'header.fullname' => 'required|string',
            'header.role' => 'required|string',
        ]);

        // Build content in the exact structure (same as store method)
        $content = [
            'header' => [
                'fullname' => $request->input('header.fullname', ''),
                'role' => $request->input('header.role', ''),
                'email' => $request->input('header.email', ''),
                'phone' => $request->input('header.phone', ''),
                'linkedin' => $request->input('header.linkedin', ''),
                'summary' => $request->input('header.summary', ''),
            ]
        ];

        // Add experience if exists
        if ($request->has('experience')) {
            $experience = [];
            foreach ($request->input('experience', []) as $exp) {
                if (!empty($exp['company']) || !empty($exp['role'])) {
                    $experience[] = [
                        'company' => $exp['company'] ?? '',
                        'role' => $exp['role'] ?? '',
                        'duration' => $exp['duration'] ?? '',
                        'location' => $exp['location'] ?? '',
                        'description' => $exp['description'] ?? '',
                    ];
                }
            }
            if (!empty($experience)) {
                $content['experience'] = $experience;
            }
        }

        // Add education if exists
        if ($request->has('education')) {
            $education = [];
            foreach ($request->input('education', []) as $edu) {
                if (!empty($edu['school']) || !empty($edu['degree'])) {
                    $education[] = [
                        'school' => $edu['school'] ?? '',
                        'degree' => $edu['degree'] ?? '',
                        'duration' => $edu['duration'] ?? '',
                        'grade' => $edu['grade'] ?? '',
                    ];
                }
            }
            if (!empty($education)) {
                $content['education'] = $education;
            }
        }

        // Add projects if exists
        if ($request->has('projects')) {
            $projects = [];
            foreach ($request->input('projects', []) as $proj) {
                if (!empty($proj['name'])) {
                    $projects[] = [
                        'name' => $proj['name'] ?? '',
                        'description' => $proj['description'] ?? '',
                        'technologies' => $proj['technologies'] ?? '',
                    ];
                }
            }
            if (!empty($projects)) {
                $content['projects'] = $projects;
            }
        }

        // Add skills if exists
        if ($request->has('skills')) {
            $skills = [];
            foreach ($request->input('skills', []) as $skill) {
                if (!empty($skill['name'])) {
                    $skills[] = [
                        'name' => $skill['name'] ?? '',
                        'level' => $skill['level'] ?? '',
                    ];
                }
            }
            if (!empty($skills)) {
                $content['skills'] = $skills;
            }
        }

        // Add languages if exists
        if ($request->has('languages')) {
            $languages = [];
            foreach ($request->input('languages', []) as $lang) {
                if (!empty($lang['name'])) {
                    $languages[] = [
                        'name' => $lang['name'] ?? '',
                        'proficiency' => $lang['proficiency'] ?? '',
                    ];
                }
            }
            if (!empty($languages)) {
                $content['languages'] = $languages;
            }
        }

        // Add achievements if exists
        if ($request->has('achievements')) {
            $achievements = [];
            foreach ($request->input('achievements', []) as $ach) {
                if (!empty($ach['title'])) {
                    $achievements[] = [
                        'title' => $ach['title'] ?? '',
                        'description' => $ach['description'] ?? '',
                    ];
                }
            }
            if (!empty($achievements)) {
                $content['achievements'] = $achievements;
            }
        }

        // Add references if exists
        if ($request->has('references')) {
            $references = [];
            foreach ($request->input('references', []) as $ref) {
                if (!empty($ref['name'])) {
                    $references[] = [
                        'name' => $ref['name'] ?? '',
                        'position' => $ref['position'] ?? '',
                        'company' => $ref['company'] ?? '',
                        'email' => $ref['email'] ?? '',
                        'phone' => $ref['phone'] ?? '',
                    ];
                }
            }
            if (!empty($references)) {
                $content['references'] = $references;
            }
        }

        // Debug: Log the content structure
        \Log::info('Updating resume content:', $content);

        $resume->update([
            'template' => $request->template,
            'is_public' => $request->boolean('is_public'),
            'content' => json_encode($content, JSON_PRETTY_PRINT),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Resume updated successfully!')
            ->with('updated_resume_id', $resume->id);
    }

    // View single resume
    public function show(Resume $resume)
    {
        // Check if resume is public or belongs to user
        if (!$resume->is_public && $resume->user_id !== auth()->id()) {
            abort(403, 'This resume is not public.');
        }

        return view('resumes.show', compact('resume'));
    }

    // Delete resume
    public function destroy(Resume $resume)
    {
        if ($resume->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Safely get resume title
        $content = $resume->content;
        if (is_string($content)) {
            $content = json_decode($content, true) ?? [];
        }
        
        $resumeTitle = $content['header']['fullname'] ?? 'Untitled Resume';
        $resume->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Resume "' . $resumeTitle . '" deleted successfully.')
            ->with('info', 'You can now create a new resume.');
    }

    public function preview(Request $request)
    {
        try {
            $data = $request->all();

            // Render Blade preview
            if (!view()->exists('resumes.partials.preview')) {
                return response()->json(['html'=>'<p class="text-danger">Preview view not found</p>']);
            }

            $html = view('resumes.partials.preview', compact('data'))->render();

            return response()->json(['html'=>$html]);

        } catch (\Throwable $e) {
            \Log::error($e);
            return response()->json([
                'html' => '<p class="text-danger">Preview error: '.$e->getMessage().'</p>'
            ], 500);
        }
    }

    public function exportPdf($id)
    {
        $resume = Resume::findOrFail($id);
        
        // Check if user can view this resume
        if ($resume->user_id !== auth()->id() && !$resume->is_public) {
            abort(403, 'Unauthorized action.');
        }
        
        // Get the template from database
        $template = $resume->template ?? 'classic';
        
        // Validate template
        $validTemplates = ['classic', 'modern', 'professional', 'creative'];
        if (!in_array($template, $validTemplates)) {
            $template = 'classic'; // Default fallback
        }
        
        // Load the specific template view
        $pdf = Pdf::loadView("resumes.templates.{$template}", [
            'resume' => $resume,
            'content' => is_string($resume->content) ? json_decode($resume->content, true) : $resume->content,
        ]);
        
        // Set PDF options
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('defaultFont', 'Helvetica');
        
        return $pdf->download("resume-{$resume->title}.pdf");
    }

    public function switchTemplate(Request $request, Resume $resume)
    {
        // Debug: Check if request is reaching
        \Log::info('Switch template request received', [
            'resume_id' => $resume->id,
            'user_id' => auth()->id(),
            'template' => $request->template
        ]);

        // Validate request
        $validated = $request->validate([
            'template' => 'required|in:classic,modern,professional,creative'
        ]);

        // Check ownership
        if ($resume->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        try {
            // Update template
            $resume->template = $validated['template'];
            $resume->save();

            \Log::info('Template updated successfully', [
                'resume_id' => $resume->id,
                'new_template' => $resume->template
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Template updated successfully',
                'template' => $resume->template
            ]);
        } catch (\Exception $e) {
            \Log::error('Template update failed', [
                'error' => $e->getMessage(),
                'resume_id' => $resume->id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update template: ' . $e->getMessage()
            ], 500);
        }
    }
}