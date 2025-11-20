<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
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
                    <a href="{{ route('submissions.create') }}" class="inline-block bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition duration-300">
                        + Ajukan Permohonan Baru
                    </a>
                </div>
            </div>

            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                     <h3 class="text-lg font-semibold text-gray-800 mb-4">5 Permohonan Terakhir Anda</h3>
                     <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="py-2 px-4 border-b">Tanggal Acara</th>
                                    <th class="py-2 px-4 border-b">Jenis Acara</th>
                                    <th class="py-2 px-4 border-b">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentSubmissions as $submission)
                                    <tr>
                                        <td class="py-2 px-4 border-b text-center">{{ \Carbon\Carbon::parse($submission->event_date)->format('d M Y') }}</td>
                                        <td class="py-2 px-4 border-b">{{ $submission->event_type }}</td>
                                        <td class="py-2 px-4 border-b text-center">
                                            <span @class([
                                            'px-2 inline-flex text-xs leading-5 font-semibold rounded-full',
                                            'bg-green-100 text-green-800' => $submission->status->name === 'Disetujui',
                                            'bg-yellow-100 text-yellow-800' => $submission->status->name === 'Pending',
                                            'bg-red-100 text-red-800' => $submission->status->name === 'Ditolak',
                                        ])>
                                            {{ $submission->status->name }}
                                        </span>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-4 px-4 text-center text-gray-500">Anda belum pernah mengajukan permohonan.</td>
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
