<?php

use App\Models\Company;
use App\Models\JobVacancy;
use App\Models\Resume;
use App\Models\User;
use App\Service\ResumeAnalysisService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Schema::create('resumes', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('fileName');
        $table->string('fileUrl');
        $table->text('contactDetails')->nullable();
        $table->text('summary')->nullable();
        $table->text('skills')->nullable();
        $table->text('experience')->nullable();
        $table->text('education')->nullable();
        $table->string('userId');
        $table->timestamps();
        $table->softDeletes();
    });

    Schema::create('job_applications', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('status');
        $table->integer('aiGeneratedScore');
        $table->text('aiGeneratedFeedback');
        $table->string('userId');
        $table->string('resumeId');
        $table->string('jobId');
        $table->timestamps();
    });

    Schema::create('companies', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('name');
        $table->timestamps();
        $table->softDeletes();
    });

    Schema::create('job_vacancies', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('title');
        $table->text('description');
        $table->string('location');
        $table->string('type');
        $table->integer('viewCount')->default(0);
        $table->integer('salary');
        $table->string('companyId');
        $table->string('categoryId')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
});

it('renders the new resume option when the user has no saved resumes', function () {
    $user = new User;
    $user->id = 'user-123';
    $user->name = 'Test Applicant';
    $user->email = 'applicant@example.test';
    $this->actingAs($user);

    $company = Company::query()->create(['name' => 'Example Company']);
    $jobVacancy = JobVacancy::query()->create([
        'title' => 'Software Engineer',
        'description' => 'Build software',
        'location' => 'Remote',
        'type' => 'Full-time',
        'salary' => 100000,
        'companyId' => $company->id,
    ]);

    $response = $this->get(route('job-vacancies.apply', $jobVacancy->id));

    $response->assertOk();
    $response->assertSee('new_resume');
});

it('creates an application when a new resume is uploaded', function () {
    $user = new User;
    $user->id = 'user-123';
    $user->name = 'Test Applicant';
    $user->email = 'applicant@example.test';
    $this->actingAs($user);

    Storage::fake('supabase');

    $analysisService = Mockery::mock(ResumeAnalysisService::class);
    $analysisService->shouldReceive('extractResumeInformation')
        ->once()
        ->withArgs(fn (string $path): bool => str_starts_with($path, 'users/user-123/resume_')
            && str_ends_with($path, '.pdf'))
        ->andReturn([
            'summary' => 'Experienced developer',
            'skills' => 'PHP',
            'experience' => 'Five years',
            'education' => 'Computer Science',
        ]);
    $this->app->instance(ResumeAnalysisService::class, $analysisService);

    $response = $this->post(route('job-vacancies.process-application', 'job-123'), [
        'resume_option' => 'new_resume',
        'resume_file' => UploadedFile::fake()->create('resume.pdf', 100, 'application/pdf'),
    ]);

    $resume = Resume::query()->firstOrFail();
    $response->assertRedirect(route('job-applications.index'));
    Storage::disk('supabase')->assertExists($resume->fileUrl);
    $this->assertDatabaseHas('job_applications', [
        'jobId' => 'job-123',
        'resumeId' => $resume->id,
        'userId' => $user->id,
        'status' => 'pending',
    ]);
});

it('requires a file when the new resume option is selected', function () {
    $user = new User;
    $user->id = 'user-123';
    $user->name = 'Test Applicant';
    $user->email = 'applicant@example.test';
    $this->actingAs($user);

    $response = $this->post(route('job-vacancies.process-application', 'job-123'), [
        'resume_option' => 'new_resume',
    ]);

    $response->assertSessionHasErrors('resume_file');
    $this->assertDatabaseCount('resumes', 0);
    $this->assertDatabaseCount('job_applications', 0);
});
