<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Data Lengkap Mahasiswa') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Lengkapi data profil mahasiswa untuk keperluan program magang.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Data Akun -->
        <div class="border-b border-gray-200 pb-6 mb-6">
            <h3 class="text-md font-medium text-gray-700 mb-4">{{ __('Data Akun') }}</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="name" :value="__('Nama Lengkap')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div>
                            <p class="text-sm mt-2 text-gray-800">
                                {{ __('Your email address is unverified.') }}

                                <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    {{ __('Click here to re-send the verification email.') }}
                                </button>
                            </p>

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-medium text-sm text-green-600">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Data Mahasiswa -->
        <div class="border-b border-gray-200 pb-6 mb-6">
            <h3 class="text-md font-medium text-gray-700 mb-4">{{ __('Data Mahasiswa') }}</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="nim" :value="__('NIM (Nomor Induk Mahasiswa)')" />
                    <x-text-input id="nim" name="nim" type="text" class="mt-1 block w-full" :value="old('nim', $user->mahasiswaDetail->nim ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('nim')" />
                </div>

                <div>
                    <x-input-label for="jurusan" :value="__('Jurusan/Program Studi')" />
                    <x-text-input id="jurusan" name="jurusan" type="text" class="mt-1 block w-full" :value="old('jurusan', $user->mahasiswaDetail->jurusan ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('jurusan')" />
                </div>

                <div>
                    <x-input-label for="universitas" :value="__('Universitas/Perguruan Tinggi')" />
                    <x-text-input id="universitas" name="universitas" type="text" class="mt-1 block w-full" :value="old('universitas', $user->mahasiswaDetail->universitas ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('universitas')" />
                </div>

                <div>
                    <x-input-label for="no_hp" :value="__('Nomor Handphone')" />
                    <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full" :value="old('no_hp', $user->mahasiswaDetail->no_hp ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('no_hp')" />
                </div>
            </div>

            <div class="mt-4">
                <x-input-label for="alamat" :value="__('Alamat Lengkap')" />
                <textarea id="alamat" name="alamat" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('alamat', $user->mahasiswaDetail->alamat ?? '') }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
            </div>
        </div>

        <!-- Data Magang -->
        <div class="border-b border-gray-200 pb-6 mb-6">
            <h3 class="text-md font-medium text-gray-700 mb-4">{{ __('Informasi Magang') }}</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="tanggal_mulai_magang" :value="__('Tanggal Mulai Magang')" />
                    <x-text-input id="tanggal_mulai_magang" name="tanggal_mulai_magang" type="date" class="mt-1 block w-full" :value="old('tanggal_mulai_magang', $user->mahasiswaDetail->tanggal_mulai_magang ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('tanggal_mulai_magang')" />
                </div>

                <div>
                    <x-input-label for="tanggal_selesai_magang" :value="__('Tanggal Selesai Magang')" />
                    <x-text-input id="tanggal_selesai_magang" name="tanggal_selesai_magang" type="date" class="mt-1 block w-full" :value="old('tanggal_selesai_magang', $user->mahasiswaDetail->tanggal_selesai_magang ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('tanggal_selesai_magang')" />
                </div>
            </div>
        </div>

        <!-- Foto Profil -->
        <div class="mb-6">
            <h3 class="text-md font-medium text-gray-700 mb-4">{{ __('Foto Profil') }}</h3>
            
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    @if(isset($user->mahasiswaDetail->foto_profil))
                        <img src="{{ asset('storage/' . $user->mahasiswaDetail->foto_profil) }}" alt="Foto Profil" class="h-24 w-24 object-cover rounded-full">
                    @else
                        <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    @endif
                </div>
                
                <div class="flex-grow">
                    <x-input-label for="foto_profil" :value="__('Upload Foto Profil')" />
                    <input id="foto_profil" name="foto_profil" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-indigo-50 file:text-indigo-700
                        hover:file:bg-indigo-100">
                    <p class="mt-1 text-sm text-gray-500">JPG, PNG, atau GIF (Maks. 2MB)</p>
                    <x-input-error class="mt-2" :messages="$errors->get('foto_profil')" />
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Simpan Data') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Data berhasil disimpan.') }}</p>
            @endif
        </div>
    </form>
</section>
