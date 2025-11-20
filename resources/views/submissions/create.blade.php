<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Formulir Pengajuan Makan Minum') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Menampilkan error validasi --}}
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Oops! Terjadi kesalahan.</strong>
                            <ul class="mt-3 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('submissions.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Tanggal Acara -->
                        <div class="mb-4">
                            <x-input-label for="event_date" :value="__('Tanggal Acara')" />
                            <x-text-input id="event_date" class="block mt-1 w-full" type="date" name="event_date" :value="old('event_date')" required autofocus />
                        </div>

                        <!-- Jenis Acara -->
                        <div class="mb-4">
                            <x-input-label for="event_type" :value="__('Jenis Acara (Contoh: Rapat Internal, Kunjungan Tamu)')" />
                            <x-text-input id="event_type" class="block mt-1 w-full" type="text" name="event_type" :value="old('event_type')" required />
                        </div>

                        <!-- Jumlah Peserta -->
                        <div class="mb-4">
                            <x-input-label for="participant_count" :value="__('Jumlah Peserta')" />
                            <x-text-input id="participant_count" class="block mt-1 w-full" type="number" name="participant_count" :value="old('participant_count')" required />
                        </div>

                        <hr class="my-6">

                        <h3 class="font-semibold text-lg mb-2">Dokumen Pendukung</h3>
                        
                        <!-- Upload Surat Permintaan -->
                        <div class="mb-4">
                            <x-input-label for="surat_permintaan" :value="__('1. Surat Permintaan Mamin (Wajib, maks: 2MB)')" />
                            <input id="surat_permintaan" type="file" name="surat_permintaan" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none mt-1">
                        </div>
                        
                        <!-- Upload Surat Tugas -->
                        <div class="mb-4">
                            <x-input-label for="surat_tugas" :value="__('2. Surat Tugas / Undangan Rapat (Opsional, maks: 2MB)')" />
                            <input id="surat_tugas" type="file" name="surat_tugas" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none mt-1">
                        </div>

                        <!-- Upload Rundown Acara -->
                        <div class="mb-4">
                            <x-input-label for="rundown_acara" :value="__('3. Rundown Acara (Opsional, maks: 2MB)')" />
                            <input id="rundown_acara" type="file" name="rundown_acara" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none mt-1">
                        </div>


                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Kirim Permohonan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
