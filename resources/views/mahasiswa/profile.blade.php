@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-semibold mb-6">{{ __('Data Lengkap Mahasiswa') }}</h2>
                
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded border border-green-300">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded border border-red-300">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="post" action="{{ route('mahasiswa.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <!-- Data Akun -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <h3 class="text-lg font-medium text-gray-700 mb-4">{{ __('Data Akun') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Nama Lengkap') }}</label>
                                <input id="name" name="name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('name', $user->name) }}" required autofocus>
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
                                <input id="email" name="email" type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Data Mahasiswa -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <h3 class="text-lg font-medium text-gray-700 mb-4">{{ __('Data Mahasiswa') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nim" class="block text-sm font-medium text-gray-700">{{ __('NIM (Nomor Induk Mahasiswa)') }}</label>
                                <input id="nim" name="nim" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('nim', $mahasiswaDetail->nim ?? '') }}" required>
                                @error('nim')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="jurusan" class="block text-sm font-medium text-gray-700">{{ __('Jurusan/Program Studi') }}</label>
                                <input id="jurusan" name="jurusan" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('jurusan', $mahasiswaDetail->jurusan ?? '') }}" required>
                                @error('jurusan')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="universitas" class="block text-sm font-medium text-gray-700">{{ __('Universitas/Perguruan Tinggi') }}</label>
                                <input id="universitas" name="universitas" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('universitas', $mahasiswaDetail->universitas ?? '') }}" required>
                                @error('universitas')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="no_hp" class="block text-sm font-medium text-gray-700">{{ __('Nomor Handphone') }}</label>
                                <input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('no_hp', $mahasiswaDetail->no_hp ?? '') }}" required>
                                @error('no_hp')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="alamat" class="block text-sm font-medium text-gray-700">{{ __('Alamat Lengkap') }}</label>
                            <textarea id="alamat" name="alamat" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('alamat', $mahasiswaDetail->alamat ?? '') }}</textarea>
                            @error('alamat')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Data Magang (Read Only) -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <h3 class="text-lg font-medium text-gray-700 mb-4">{{ __('Informasi Magang') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Status Magang') }}</label>
                                <div class="mt-1 p-3 bg-gray-50 rounded-md">
                                    @if($mahasiswaDetail && $mahasiswaDetail->status_magang)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $mahasiswaDetail->status_magang == 'berlangsung' ? 'bg-green-100 text-green-800' : 
                                               ($mahasiswaDetail->status_magang == 'selesai' ? 'bg-blue-100 text-blue-800' : 
                                               ($mahasiswaDetail->status_magang == 'belum dimulai' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                            {{ ucwords(str_replace('_', ' ', $mahasiswaDetail->status_magang)) }}
                                        </span>
                                    @else
                                        <span class="text-gray-500">Belum diatur</span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Pembimbing') }}</label>
                                <div class="mt-1 p-3 bg-gray-50 rounded-md">
                                    <span class="text-gray-900">{{ $mahasiswaDetail->pembimbing->name ?? 'Belum ditentukan' }}</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Tanggal Mulai Magang') }}</label>
                                <div class="mt-1 p-3 bg-gray-50 rounded-md">
                                    <span class="text-gray-900">{{ $mahasiswaDetail->tanggal_mulai_magang ? \Carbon\Carbon::parse($mahasiswaDetail->tanggal_mulai_magang)->format('d/m/Y') : 'Belum diatur' }}</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Tanggal Selesai Magang') }}</label>
                                <div class="mt-1 p-3 bg-gray-50 rounded-md">
                                    <span class="text-gray-900">{{ $mahasiswaDetail->tanggal_selesai_magang ? \Carbon\Carbon::parse($mahasiswaDetail->tanggal_selesai_magang)->format('d/m/Y') : 'Belum diatur' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Foto Profil -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-700 mb-4">{{ __('Foto Profil') }}</h3>
                        
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                @if(isset($mahasiswaDetail->foto_profil))
                                    <img src="{{ asset('storage/' . $mahasiswaDetail->foto_profil) }}" alt="Foto Profil" class="h-24 w-24 object-cover rounded-full">
                                @else
                                    <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="flex-grow">
                                <label for="foto_profil" class="block text-sm font-medium text-gray-700">{{ __('Upload Foto Profil') }}</label>
                                <input id="foto_profil" name="foto_profil" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100">
                                <p class="mt-1 text-sm text-gray-500">JPG, PNG, atau GIF (Maks. 2MB)</p>
                                @error('foto_profil')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Simpan Data') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection