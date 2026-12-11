<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.18em] text-indigo-300">
                    Your career journey
                </p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    {{ __('My Applications') }}
                </h1>
                <p class="mt-2 text-sm text-zinc-400">
                    Keep track of the roles you have applied for.
                </p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-sm text-zinc-300">
                {{ $jobApplications->total() }} {{ Str::plural('application', $jobApplications->total()) }}
            </span>
        </div>
    </x-slot>

    <main class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            @if (session('success'))
                <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.78-9.72a.75.75 0 0 0-1.06-1.06L9 10.94 7.28 9.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.06 0l4.25-4.25Z" clip-rule="evenodd" />
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="space-y-4">
                @forelse ($jobApplications as $jobApplication)
                    @php
                        $statusStyles = match (strtolower($jobApplication->status)) {
                            'accepted' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200',
                            'rejected' => 'border-rose-400/20 bg-rose-400/10 text-rose-200',
                            default => 'border-amber-400/20 bg-amber-400/10 text-amber-200',
                        };
                        /** @var \Illuminate\Filesystem\FilesystemAdapter $supabaseStorage */
                        $supabaseStorage = Storage::disk('supabase');
                    @endphp

                    <article class="group rounded-2xl border border-white/10 bg-white/[0.04] p-5 shadow-lg shadow-black/10 transition hover:border-indigo-400/30 hover:bg-white/[0.06] sm:p-6">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full border border-indigo-400/20 bg-indigo-400/10 px-3 py-1 text-xs font-semibold text-indigo-200">
                                        {{ $jobApplication->jobVacancy->type }}
                                    </span>
                                    <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $statusStyles }}">
                                        {{ ucfirst($jobApplication->status) }}
                                    </span>
                                </div>

                                <h2 class="mt-4 text-xl font-semibold tracking-tight text-white sm:text-2xl">
                                    <a href="{{ route('job-vacancies.show', $jobApplication->jobVacancy->id) }}"
                                        class="rounded-sm decoration-indigo-300 underline-offset-4 hover:text-indigo-200 hover:underline focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                        {{ $jobApplication->jobVacancy->title }}
                                    </a>
                                </h2>
                                <p class="mt-1 text-sm font-medium text-zinc-300">
                                    {{ $jobApplication->jobVacancy->company->name }}
                                </p>
                                <p class="mt-2 flex items-center gap-2 text-sm text-zinc-400">
                                    <svg class="h-4 w-4 shrink-0 text-zinc-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="m9.69 18.94.01.01.01-.01.03-.03.1-.1a24.8 24.8 0 0 0 1.44-1.7c.9-1.15 1.83-2.57 2.57-4.08.73-1.5 1.3-3.13 1.3-4.69a6.15 6.15 0 1 0-12.3 0c0 1.56.57 3.19 1.3 4.69.74 1.51 1.67 2.93 2.57 4.08a24.8 24.8 0 0 0 1.44 1.7l.1.1.03.03ZM10 11.25a2.75 2.75 0 1 0 0-5.5 2.75 2.75 0 0 0 0 5.5Z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $jobApplication->jobVacancy->location }}
                                </p>
                            </div>

                            <div class="flex shrink-0 flex-col gap-3 border-t border-white/10 pt-4 text-sm sm:flex-row sm:items-center sm:justify-between lg:min-w-64 lg:flex-col lg:items-end lg:border-0 lg:pt-0">
                                @if ($jobApplication->aiGeneratedScore !== null)
                                    <div class="text-left sm:text-right">
                                        <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Resume match</p>
                                        <p class="mt-1 text-lg font-semibold text-white">{{ $jobApplication->aiGeneratedScore }}<span class="text-sm text-zinc-400">/100</span></p>
                                    </div>
                                @endif
                                <div class="text-left sm:text-right">
                                    <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Applied</p>
                                    <p class="mt-1 font-medium text-zinc-200">{{ $jobApplication->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>

                        @if (filled($jobApplication->aiGeneratedFeedback))
                            <div class="mt-5 rounded-xl border border-indigo-400/15 bg-indigo-400/[0.06] px-4 py-4 sm:px-5">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-indigo-200">
                                    AI feedback
                                </h3>
                                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-zinc-300">
                                    {{ $jobApplication->aiGeneratedFeedback }}
                                </p>
                            </div>
                        @endif

                        <div class="mt-5 flex flex-col gap-3 border-t border-white/10 pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="min-w-0 truncate text-sm text-zinc-400">
                                <span class="text-zinc-500">Resume:</span>
                                <span class="ml-1 text-zinc-200">{{ $jobApplication->resume->fileName }}</span>
                            </p>
                            <a href="{{ Storage::disk('supabase')->url($jobApplication->resume->fileUrl) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-300 transition hover:text-indigo-200">
                                View resume
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 0 0 1.06 0L13.5 7.56v4.69a.75.75 0 0 0 1.5 0V5.75a.75.75 0 0 0-.75-.75H8.5a.75.75 0 0 0 0 1.5h4.69l-7.97 7.22a.75.75 0 0 0 0 1.06Z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/15 bg-white/[0.03] px-6 py-16 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-400/10 text-indigo-300">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5.75A2.75 2.75 0 0 1 10.75 3h2.5A2.75 2.75 0 0 1 16 5.75V7m-12 0h16v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Zm0 5h16m-10 0v2m4-2v2" />
                            </svg>
                        </div>
                        <h2 class="mt-5 text-lg font-semibold text-white">No applications yet</h2>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-zinc-400">
                            When you apply for a role, you’ll find its status and details here.
                        </p>
                        <a href="{{ route('dashboard') }}"
                            class="mt-6 inline-flex items-center rounded-lg bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-zinc-900">
                            Explore open roles
                        </a>
                    </div>
                @endforelse
            </div>

            @if ($jobApplications->hasPages())
                <div class="mt-8">
                    {{ $jobApplications->links() }}
                </div>
            @endif
        </div>
        <div class="mt-4">
            {{ $jobApplications->links() }}
        </div>
    </main>
</x-app-layout>