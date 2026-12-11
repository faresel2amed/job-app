<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __($jobVacancy->title) }} - Details
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="bg-white/10 shadow rounded-lg p-6 max-w-7xl mx-auto">
            <a href="{{ route("dashboard") }}" class="bg-green-600 text-white p-2 rounded-lg inline-block mb-6">← Back
                To Jobs</a>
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
                        <a href="{{ route("job-vacancies.apply", $jobVacancy->id) }}"
                            class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-purple-950/30 transition duration-200 hover:-translate-y-0.5 hover:from-violet-500 hover:to-purple-500 hover:shadow-purple-900/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-purple-300 focus-visible:ring-offset-2 focus-visible:ring-offset-black">Apply
                            Now</a>
                    </div>
                    <div class="grid grid-cols-3 gap-4 mt-6">
                        <div class="col-span-2">
                            <h2 class="text-lg font-bold text-white">Job Description</h2>
                            <p class="text-gray-400">{{ $jobVacancy->description }}</p>
                        </div>
                        <div class="col-span-1">
                            <h2 class="text-lg font-bold text-white">Job Overview</h2>
                            <div class="bg-gray-900 rounded-lg p-6 space-y-4">
                                <div>
                                    <p class="text-gray-400">Published At</p>
                                    <p class="text-white">{{ $jobVacancy->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Company</p>
                                    <p class="text-white">{{ $jobVacancy->company->name }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Location</p>
                                    <p class="text-white">{{ $jobVacancy->location }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Salary</p>
                                    <p class="text-white">{{ '$' . number_format(num: $jobVacancy->salary) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Type</p>
                                    <p class="text-white">{{ $jobVacancy->type }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Job Category</p>
                                    <p class="text-white">{{ $jobVacancy->jobCategory->name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>