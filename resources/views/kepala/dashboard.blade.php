<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Kepala Departemen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    Selamat datang, <span class="font-bold">{{ Auth::user()->full_name }}</span>!
                </div>
            </div>
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Permohonan Menunggu Persetujuan Anda</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="py-2 px-4 border-b">Tanggal Acara</th>
                                    <th class="py-2 px-4 border-b">Jenis Acara</th>
                                    <th class="py-2 px-4 border-b">Diajukan Oleh</th>
                                    <th class="py-2 px-4 border-b">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendingApprovals as $submission)
                                    <tr>
                                        <td class="py-2 px-4 border-b text-center">{{ \Carbon\Carbon::parse($submission->event_date)->format('d M Y') }}</td>
                                        <td class="py-2 px-4 border-b">{{ $submission->event_type }}</td>
                                        <td class="py-2 px-4 border-b">{{ $submission->user->full_name }}</td>
                                        <td class="py-2 px-4 border-b text-center">
                                            <a href="{{ route('submissions.show', $submission->id) }}" class="text-blue-500 hover:underline">Lihat Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 px-4 text-center text-gray-500">Tidak ada permohonan yang menunggu persetujuan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
