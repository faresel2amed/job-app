<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyJobRequest;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\Resume;
use App\Service\ResumeAnalysisService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class JobVacancyController extends Controller
{
    public function __construct(private readonly ResumeAnalysisService $resumeAnalysisService)
    {
    }

    public function show(string $id): View
    {
        $jobVacancy = JobVacancy::findOrFail($id);

        return view('job-vacancies.show', compact('jobVacancy'));
    }

    public function apply(string $id): View
    {
        $jobVacancy = JobVacancy::findOrFail($id);
        $resumes = Resume::query()
            ->where('userId', auth()->id())
            ->get();

        return view('job-vacancies.apply', compact('jobVacancy', 'resumes'));
    }

    public function processApplication(ApplyJobRequest $request, string $id): RedirectResponse
    {
        $jobVacancy = JobVacancy::findOrFail($id);
        if ($request->input('resume_option') === 'new_resume') {
            $file = $request->file('resume_file');
            $extension = $file->getClientOriginalExtension();
            $originalName = $file->getClientOriginalName();

            $fileName = 'resume_' . time() . '.' . $extension;

            $path = Storage::disk('supabase')->putFileAs(
                'users/' . auth()->id(),
                $file,
                $fileName
            );

            $extractedInfo = $this->resumeAnalysisService->extractResumeInformation($path);

            $resume = Resume::create([
                'fileName' => $originalName,
                'fileUrl' => $path,
                'userId' => auth()->id(),
                'contactDetails' => json_encode([
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                ]),
                'summary' => $extractedInfo['summary'],
                'skills' => is_array($extractedInfo['skills'])
                    ? json_encode($extractedInfo['skills'])
                    : $extractedInfo['skills'],
                'experience' => is_array($extractedInfo['experience'])
                    ? json_encode($extractedInfo['experience'])
                    : $extractedInfo['experience'],
                'education' => is_array($extractedInfo['education'])
                    ? json_encode($extractedInfo['education'])
                    : $extractedInfo['education'],
            ]);

            $resumeId = $resume->id;
        } else {
            $resume = Resume::query()
                ->where('userId', auth()->id())
                ->findOrFail($request->input('resume_option'));
            $extractedInfo = $resume->only(['summary', 'skills', 'experience', 'education']);
            $resumeId = $resume->id;
        }

        $evaluation = $this->resumeAnalysisService->analyzeResume($jobVacancy, $extractedInfo);

        JobApplication::create([
            'status' => 'pending',
            'jobId' => $id,
            'resumeId' => $resumeId,
            'userId' => auth()->id(),
            'aiGeneratedScore' => $evaluation['aiGeneratedScore'],
            'aiGeneratedFeedback' => $evaluation['aiGeneratedFeedback'],
        ]);

        return redirect()->route('job-applications.index')
            ->with('success', 'Application submitted successfully');
    }
}
