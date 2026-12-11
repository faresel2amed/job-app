<?php

namespace App\Service;

use Exception;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\Log;
use Spatie\PdfToText\Pdf;
use Storage;

class ResumeAnalysisService
{
    public function extractResumeInformation(string $storagePath): array
    {
        $extractedText = $this->mPDF($storagePath);
        $rawText = mb_convert_encoding($extractedText, 'UTF-8', 'UTF-8');

        if (!mb_check_encoding($rawText, 'UTF-8')) {
            Log::error('Resume text is still not valid UTF-8');

            throw new Exception('Resume text contains invalid UTF-8 characters.');
        }

        Log::debug('Resume text encoding check passed', [
            'bytes' => strlen($rawText),
            'characters' => mb_strlen($rawText, 'UTF-8'),
        ]);
        $chat = Gemini::generativeModel(
            model: 'gemini-3.5-flash-lite'
        )->startChat();

        $response = $chat->sendMessage(
            "Parse the following resume content.

Return ONLY a valid JSON object.
Do not use markdown.
Do not wrap the JSON in ```json.
Do not add explanations.

The JSON object must contain exactly these keys:

summary
skills
experience
education

If information is not found, return an empty string.

Resume content:
{$rawText}"
        );
        $result = $response->candidates[0]->content->parts[0]->text;
        Log::debug('gemini response' . $result);

        $parsedResult = json_decode($result, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsedResult)) {
            Log::error(message: 'Failed to parse Gemini response: ' . json_last_error_msg());
            throw new Exception('Error Processing Request', 1);
        }

        $requiredKeys = ['summary', 'skills', 'experience', 'education'];
        $missingKeys = array_diff($requiredKeys, array_keys($parsedResult));

        if (count(value: $missingKeys) > 0) {
            Log::error(message: 'Missing required keys: ' . implode(separator: ', ', array: $missingKeys));
            throw new Exception(message: 'Missing required keys in the parsed result');
        }

        return [
            'summary' => $parsedResult['summary'] ?? '',
            'skills' => $parsedResult['skills'] ?? '',
            'experience' => $parsedResult['experience'] ?? '',
            'education' => $parsedResult['education'] ?? '',
        ];
    }

    public function analyzeResume($jobVacancy, $resumeData)
    {
        try {
            $jobDetails = json_encode([
                'job_title' => $jobVacancy->title,
                'job_description' => $jobVacancy->description,
                'job_location' => $jobVacancy->location,
                'job_type' => $jobVacancy->type,
                'job_salary' => $jobVacancy->salary,
            ]);

            $resumeDetails = json_encode($resumeData);

            $chat = Gemini::generativeModel(
                model: 'gemini-3.5-flash-lite'
            )->startChat();

            $response = $chat->sendMessage(
                "You are a professional HR recruiter.

Your task is to analyze the job vacancy and the candidate's resume to determine how well the candidate fits the job.

Evaluate the candidate based on the requirements, responsibilities, skills, experience, and education mentioned in the job vacancy and compare them with the candidate's resume.

Provide:
1. A suitability score from 0 to 100.
2. Detailed and specific feedback explaining why the candidate is or is not a good fit for this particular job.

Return ONLY a valid JSON object.
Do not use Markdown.
Do not use ```json.
Do not add any explanation outside the JSON object.

The JSON object must contain exactly these keys:
{
    \"aiGeneratedScore\": 0,
    \"aiGeneratedFeedback\": \"\"
}

The aiGeneratedScore must be an integer between 0 and 100.
The aiGeneratedFeedback must be detailed, specific to the job vacancy and candidate resume, and explain the strengths, weaknesses, and overall suitability of the candidate.

Job details:
{$jobDetails}

Candidate resume:
{$resumeDetails}"

            );
            $result = $response->candidates[0]->content->parts[0]->text;
            Log::debug("Gemini evaluation" . $result);
            $parseResult = json_decode($result, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to parse Gemini response: ' . json_last_error_msg());
                throw new Exception('Failed to parse Gemini response');
            }
            if (
                ! \is_array($parseResult)
                || ! isset($parseResult['aiGeneratedScore'])
                || ! \is_int($parseResult['aiGeneratedScore'])
                || $parseResult['aiGeneratedScore'] < 0
                || $parseResult['aiGeneratedScore'] > 100
                || ! isset($parseResult['aiGeneratedFeedback'])
                || ! \is_string($parseResult['aiGeneratedFeedback'])
            ) {
                Log::error('Gemini evaluation response is missing required fields or contains invalid values');
                throw new Exception('Invalid Gemini evaluation response');
            }

            return $parseResult;

        } catch (Exception $e) {
            Log::error(message: 'Error analyzing resume: ' . $e->getMessage());
            return [
                'aiGeneratedScore' => 0,
                'aiGeneratedFeedback' => 'An error occurred while analyzing the resume. Please try again later.'
            ];
        }
    }

    public function mPDF(string $storagePath): string
    {
        if (!Storage::disk('supabase')->exists($storagePath)) {
            throw new Exception('File not found');
        }

        $pdfContent = Storage::disk('supabase')->get($storagePath);
        if ($pdfContent === '') {
            throw new Exception('Failed to read file');
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'resume');
        if ($tempFile === false) {
            throw new Exception('Could not create temporary file');
        }

        try {
            if (file_put_contents($tempFile, $pdfContent) === false) {
                throw new Exception('Failed to write temporary file');
            }

            $instance = new Pdf(config('services.pdf_to_text.binary'));
            $instance->setPdf($tempFile);

            return $instance->text();
        } finally {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }

    }
}
