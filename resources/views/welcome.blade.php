<x-main-layout title="Sha8alni - Find Your Dream Job">
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
        <div class="inline-flex items-center mb-3" x-cloak x-show="show"
            x-transition:enter="transition ease-out duration-1000" x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100">
            <h4 class="text-sm font-bold text-white/60 rounded-full bg-white/10 px-3 py-1 w-fit">Sha8alni</h4>
        </div>
    </div>

    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <h1 class="text-4xl sm:text-6xl md:text-6xl font-bold mb-6 tracking-tight">
                <span class="text-white">Find Your</span>
                <br>
                <span class="text-violet-600 font-serif italic">Dream Job</span>
            </h1>
        </div>
    </div>

    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <p class="text-white/60">
                Connect with top employers, and find exiting opportunities
            </p>
        </div>
    </div>

    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route(name: 'register') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 px-7 py-3.5 text-base font-semibold text-white shadow-lg shadow-purple-950/30 transition duration-200 hover:-translate-y-0.5 hover:from-violet-500 hover:to-purple-500 hover:shadow-purple-900/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-purple-300 focus-visible:ring-offset-2 focus-visible:ring-offset-black">
                    Create an Account
                </a>
                <a href="{{ route(name: 'login') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-purple-300/25 bg-white/5 px-7 py-3.5 text-base font-semibold text-purple-100 backdrop-blur-sm transition duration-200 hover:-translate-y-0.5 hover:border-purple-300/50 hover:bg-purple-500/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-purple-300 focus-visible:ring-offset-2 focus-visible:ring-offset-black">
                    Login
                </a>
            </div>
        </div>
    </div>
</x-main-layout>