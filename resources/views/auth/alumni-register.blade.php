@extends('layouts.auth-layouts')

@section('title', 'Registrasi Alumni')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex justify-center items-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 lg:p-12">
            <div class="w-full flex justify-center items-center space-x-1.5 mb-2">
                <img src="/images/logo.png" alt="syneps-logo" class="w-14 h-14">
                <h1 class="font-extrabold text-2xl sm:text-3xl text-transparent bg-clip-text bg-gradient-to-br from-teal-300 via-emerald-300 to-emerald-400">
                    Syneps Academy
                </h1>
            </div>
            <p class="text-gray-600 mb-8 text-center">
                Registrasi Alumni Baru
            </p>
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="space-y-6" action="{{ route('alumni.register.store') }}" method="POST" enctype="multipart/form-data" onsubmit="console.log('Form submitted');">
                @csrf
                
                <x-fragments.text-field id="name" name="name" type="text"
                    label="Nama Lengkap" placeholder="Masukan nama lengkap" :value="old('name')"
                    :error="$errors->first('name')" required />

                <x-fragments.text-field id="email" name="email" type="email"
                    label="Email" placeholder="Masukan email" :value="old('email')"
                    :error="$errors->first('email')" required />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-fragments.text-field id="password" name="password" type="password"
                        label="Password" placeholder="Masukan password" :value="old('password')"
                        :error="$errors->first('password')" required />

                    <x-fragments.text-field id="password_confirmation" name="password_confirmation" type="password"
                        label="Konfirmasi Password" placeholder="Konfirmasi password" required />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-fragments.text-field id="no_hp" name="no_hp" type="text"
                        label="Nomor HP" placeholder="Nomor handphone" :value="old('no_hp')"
                        :error="$errors->first('no_hp')" required />

                    <x-fragments.text-field id="angkatan" name="angkatan" type="text"
                        label="Angkatan" placeholder="Contoh: Batch 1, Batch 2" :value="old('angkatan')"
                        :error="$errors->first('angkatan')" required />
                </div>

                <x-fragments.gradient-button type="submit">
                    Daftar Sekarang
                </x-fragments.gradient-button>
            </form>

            <!-- Back to Login Link -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Sudah punya akun? 
                    <a href="{{ route('login.index') }}" class="font-medium text-teal-600 hover:text-teal-500 transition duration-200">
                        Login di sini
                    </a>
                </p>
            </div>

            <!-- Info Box -->
            <div class="mt-4 bg-teal-50 border border-teal-200 rounded-md p-3">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-4 w-4 text-teal-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-2">
                        <h3 class="text-xs font-medium text-teal-800">Informasi Penting</h3>
                        <div class="mt-1 text-xs text-teal-700">
                            <p>Akun akan menunggu verifikasi admin. Profil lengkap dapat diisi setelah disetujui.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    const placeholder = document.getElementById('placeholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
