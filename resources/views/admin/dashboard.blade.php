<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome Card --}}
            <div class="bg-gradient-to-r from-indigo-700 to-indigo-500 overflow-hidden shadow-lg rounded-xl">
                <div class="p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Selamat datang, <span class="font-bold">{{ Auth::user()->full_name }}</span>!</h3>
                        <p class="text-indigo-100 mt-1">Anda login sebagai <span class="font-semibold">Admin Sistem</span></p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('logout') }}" class="bg-white text-indigo-700 px-4 py-2 rounded-lg font-semibold hover:bg-indigo-100 transition">
                            Keluar
                        </a>
                    </div>
                </div>
            </div>

            {{-- Statistik Sistem --}}
            <div class="mt-10">
                <h3 class="text-xl font-bold text-white mb-6">📊 Statistik Sistem</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                    {{-- Total Permohonan --}}
                    <div class="bg-gray-800 rounded-xl p-6 shadow-md hover:shadow-lg hover:-translate-y-1 transform transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-gray-400 text-sm">Total Permohonan</h4>
                                <p class="text-4xl font-extrabold text-white mt-2">{{ $stats['totalSubmissions'] }}</p>
                            </div>
                            <div class="p-3 bg-indigo-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V9H3v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Permohonan Pending --}}
                    <div class="bg-gray-800 rounded-xl p-6 shadow-md hover:shadow-lg hover:-translate-y-1 transform transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-gray-400 text-sm">Permohonan Pending</h4>
                                <p class="text-4xl font-extrabold text-yellow-400 mt-2">{{ $stats['pendingSubmissions'] }}</p>
                            </div>
                            <div class="p-3 bg-yellow-500 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Permohonan Disetujui --}}
                    <div class="bg-gray-800 rounded-xl p-6 shadow-md hover:shadow-lg hover:-translate-y-1 transform transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-gray-400 text-sm">Permohonan Disetujui</h4>
                                <p class="text-4xl font-extrabold text-green-400 mt-2">{{ $stats['approvedSubmissions'] }}</p>
                            </div>
                            <div class="p-3 bg-green-500 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Total Pengguna --}}
                    <div class="bg-gray-800 rounded-xl p-6 shadow-md hover:shadow-lg hover:-translate-y-1 transform transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-gray-400 text-sm">Total Pengguna</h4>
                                <p class="text-4xl font-extrabold text-blue-400 mt-2">{{ $stats['totalUsers'] }}</p>
                            </div>
                            <div class="p-3 bg-blue-500 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m0 0A4 4 0 017 4a4 4 0 014 4m6 0a4 4 0 014 4m-4 0a4 4 0 01-8 0" />
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
