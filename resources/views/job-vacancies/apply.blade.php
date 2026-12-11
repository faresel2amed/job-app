<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __($jobVacancy->title) }} - Apply
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="bg-white/10 shadow rounded-lg p-6 max-w-7xl mx-auto">
            <a href="{{ route("job-vacancies.show", $jobVacancy->id) }}"
                class="bg-green-600 text-white p-2 rounded-lg inline-block mb-6">← Back
                To Job Details</a>
            <div class="border-b border-white/10 pb-6">
                <div class="flex items-start justify-between flex-col">
                    <h1 class="text-2xl font-bold">{{ $jobVacancy->title }}</h1>
                    <p class="text-md text-gray-400">{{ $jobVacancy->company->name }}</p>
                    <div class="flex w-full items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <p class="text-sm text-gray-400">{{ $jobVacancy->location }}</p>
                            <span class="text-gray-400">•</span>
                            <p class="text-sm text-gray-400">{{ "$" . number_format($jobVacancy->salary) }}</p>
                            <p class="text-sm bg-indigo-500 text-white p-2 rounded-lg">{{ $jobVacancy->type }}</p>
                        </div>
                    </div>
                    <div class="grid w-full grid-cols-3 gap-4 mt-6">
                        <form action="{{ route("job-vacancies.process-application", $jobVacancy->id) }}" method="post"
                            enctype="multipart/form-data" class="col-span-3 w-full space-y-6">
                            @csrf

                            @if ($errors->any())
                                <div class="bg-red-500 text-white p-4 rounded-lg">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>

                            @endif
                            <!-- Resume Selection -->
                            <div>
                                <h3 class="text-xl font-semibold text-white mb-4">Choose Your Resume</h3>

                                <div class="mb-6">
                                    <x-input-label for="resume" value="Select from your existing resumes:" />
                                    <!-- List of Resumes -->
                                    <div class="space-y-4">
                                        @forelse ($resumes as $resume)
                                            <div class="flex items-center gap-2">
                                                <input type="radio" name="resume_option" id="{{ $resume->id }}"
                                                    value="{{ $resume->id }}"
                                                    class="{{ $errors->has('resume_option') ? 'border-red-500' : 'border-gray-600' }}">
                                                <label for="{{ $resume->id }}" class="text-white cursor-pointer">
                                                    {{ $resume->fileName }}
                                                    <span
                                                        class="text-gray-400 text-sm">{{ $resume->created_at->format('M d,Y') }}</span>
                                                </label>
                                            </div>
                                        @empty
                                            <span class="text-gray-400 text-sm">No resumes found</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            <!-- Upload New Resume -->
                            <div
                                x-data="{ fileName: '', hasError: {{ $errors->has('resume_file') ? 'true' : 'false' }} }">
                                <div class="flex items-center gap-2">
                                    <input x-ref="newResumeRadio" type="radio" name="resume_option" id="new_resume"
                                        value="new_resume"
                                        class="{{ $errors->has('resume_option') ? 'border-red-500' : 'border-gray-600' }}">
                                    <x-input-label class="text-white cursor-pointer" for="new_resume" value="upload a new resume:" />
                                </div>
                                <div class="flex items-center">
                                    <div class="flex-1">
                                        <label for="new_resume_file" class="block text-white cursor-pointer">
                                            <div class="border-2 border-dashed rounded-lg p-4 transition {{ $errors->has('resume_file') ? 'border-red-500 hover:border-red-500' : 'border-gray-600 hover:border-blue-500' }}"
                                                :class="{ 'border-blue-500': fileName && !hasError }">
                                                <input type="file" name="resume_file" id="new_resume_file"
                                                    class="hidden" accept=".pdf"
                                                    @change="fileName = $event.target.files.length ? $event.target.files[0].name : ''; $refs.newResumeRadio.checked = true" />
                                                <div class="text-center">
                                                    <template x-if="!fileName">
                                                        <p class="text-gray-400">Click to upload PDF <span
                                                                class="font-semibold">(Max 5MB)</span></p>
                                                    </template>
                                                    <template x-if="fileName">
                                                        <div>
                                                            <p x-text="fileName" class="mt-2 text-blue-400"></p>
                                                            <p class="text-gray-400 text-sm mt-1">Click To Change File
                                                            </p>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div>
                                <x-primary-button class="w-full">
                                    Apply Now
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>