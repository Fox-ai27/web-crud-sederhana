<x-app-layout>
    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 transition-colors duration-300 overflow-hidden shadow-sm sm:rounded-lg border dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @auth
                        <h2 class="flex font-semibold text-xl text-gray-800 dark:text-white leading-tight justify-center">
                            {{ __('Selamat Datang') }}
                        </h2>
                        
                        <p class="mt-5 text-gray-600 dark:text-gray-300">
                            Bro <strong>{{ Auth::user()->name }}</strong> udah login langsung ke Dashboard aja
                        </p>
                        
                        <a href="{{ url('/dashboard') }}" class="inline-block mt-2 text-blue-600 dark:text-blue-400 underline hover:text-blue-800 dark:hover:text-blue-300">
                            Dashboard
                        </a>
                    @else
                        <p class="flex justify-center text-gray-700 dark:text-white font-medium transition-colors duration-300">
                            Silakan Login Terlebih Dahulu untuk Mengakses Tugas
                        </p>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>