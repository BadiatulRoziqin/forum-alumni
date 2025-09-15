@extends('layouts.dashboard-layouts')

@section('title', 'Pengaturan')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Pengaturan</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- User Info Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="text-center">
                        <div class="mb-4">
                            @if($user->avatar && file_exists(public_path('images/avatar/' . $user->avatar)))
                                <img src="{{ asset('images/avatar/' . $user->avatar) }}" 
                                     alt="Avatar" 
                                     class="w-24 h-24 rounded-full mx-auto object-cover border-4 border-gray-200">
                            @else
                                <div class="w-24 h-24 rounded-full mx-auto bg-gray-300 flex items-center justify-center border-4 border-gray-200">
                                    <i class="fa-solid fa-user text-2xl text-gray-600"></i>
                                </div>
                            @endif
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-1">{{ $user->name }}</h3>
                        <p class="text-gray-600 mb-2">{{ $user->email }}</p>
                        <span class="inline-block px-3 py-1 text-xs font-medium rounded-full
                            @if($user->role === 'admin') bg-red-100 text-red-800
                            @elseif($user->role === 'alumni') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($user->role) }}
                        </span>
                        @if($user->role === 'alumni')
                            <div class="mt-2">
                                <span class="inline-block px-3 py-1 text-xs font-medium rounded-full
                                    @if($user->status === 'approved') bg-green-100 text-green-800
                                    @elseif($user->status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </div>
                        @endif
                    </div>
                    
                    @if($user->role === 'alumni' && $user->alumniProfile)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-800 mb-3">Informasi Alumni</h4>
                            <div class="space-y-2 text-sm text-gray-600">
                                <div class="flex justify-between">
                                    <span class="font-medium">No HP:</span>
                                    <span>{{ $user->alumniProfile->no_hp ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium">Angkatan:</span>
                                    <span>{{ $user->alumniProfile->angkatan ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium">Status Kerja:</span>
                                    <span class="capitalize">{{ $user->alumniProfile->status ?? 'Belum Bekerja' }}</span>
                                </div>
                                @if($user->alumniProfile->status === 'sudah bekerja' && $user->alumniProfile->pekerjaan)
                                    <div class="flex justify-between">
                                        <span class="font-medium">Pekerjaan:</span>
                                        <span>{{ $user->alumniProfile->pekerjaan }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="text-sm text-gray-600">
                            <p><strong>Bergabung:</strong> {{ $user->created_at->format('d M Y') }}</p>
                            <p><strong>Terakhir update:</strong> {{ $user->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Forms -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Profile Settings -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-800">
                            <i class="fa-solid fa-user mr-2"></i>
                            Informasi Profil
                        </h2>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('settings.profile') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                           required>
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                           required>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label for="avatar" class="block text-sm font-medium text-gray-700 mb-2">
                                    Avatar
                                </label>
                                <input type="file" id="avatar" name="avatar" accept="image/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maksimal 2MB.</p>
                            </div>
                            <div class="mt-6">
                                <button type="submit" 
                                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200">
                                    <i class="fa-solid fa-save mr-2"></i>
                                    Simpan Profil
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Alumni Profile Settings (Only for Alumni) -->
                @if($user->role === 'alumni')
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-800">
                            <i class="fa-solid fa-graduation-cap mr-2"></i>
                            Informasi Alumni
                        </h2>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('settings.alumni-profile') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Editable No HP field -->
                                <div>
                                    <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                                        No HP <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="no_hp" name="no_hp" 
                                           value="{{ old('no_hp', $user->alumniProfile->no_hp ?? '') }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                           placeholder="Masukkan nomor HP" required>
                                </div>
                                <!-- Read-only Angkatan field -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Angkatan
                                    </label>
                                    <input type="text" value="{{ $user->alumniProfile->angkatan ?? '-' }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-600" 
                                           readonly>
                                    <p class="text-xs text-gray-500 mt-1">Data ini tidak dapat diubah.</p>
                                </div>
                            </div>
                            
                            <!-- Editable fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label for="status_pekerjaan" class="block text-sm font-medium text-gray-700 mb-2">
                                        Status Pekerjaan <span class="text-red-500">*</span>
                                    </label>
                                    <select id="status_pekerjaan" name="status_pekerjaan" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                            onchange="togglePekerjaanField()" required>
                                        <option value="belum bekerja" {{ ($user->alumniProfile->status ?? 'belum bekerja') === 'belum bekerja' ? 'selected' : '' }}>
                                            Belum Bekerja
                                        </option>
                                        <option value="sudah bekerja" {{ ($user->alumniProfile->status ?? '') === 'sudah bekerja' ? 'selected' : '' }}>
                                            Sudah Bekerja
                                        </option>
                                    </select>
                                </div>
                                <div id="pekerjaan-field" style="display: {{ ($user->alumniProfile->status ?? 'belum bekerja') === 'sudah bekerja' ? 'block' : 'none' }};">
                                    <label for="pekerjaan" class="block text-sm font-medium text-gray-700 mb-2">
                                        Pekerjaan <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="pekerjaan" name="pekerjaan" 
                                           value="{{ old('pekerjaan', $user->alumniProfile->pekerjaan ?? '') }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                           placeholder="Masukkan pekerjaan Anda">
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" 
                                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-200">
                                    <i class="fa-solid fa-save mr-2"></i>
                                    Simpan Informasi Alumni
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Password Settings -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-800">
                            <i class="fa-solid fa-lock mr-2"></i>
                            Ubah Password
                        </h2>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('settings.password') }}" method="POST">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                                        Password Saat Ini <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="password" id="current_password" name="current_password" 
                                               class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                               required>
                                        <button type="button" onclick="togglePassword('current_password', 'current_eye')" 
                                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                            <i id="current_eye" class="fa-solid fa-eye text-gray-400 hover:text-gray-600"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">
                                        Password Baru <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="password" id="new_password" name="new_password" 
                                               class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                               required>
                                        <button type="button" onclick="togglePassword('new_password', 'new_eye')" 
                                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                            <i id="new_eye" class="fa-solid fa-eye text-gray-400 hover:text-gray-600"></i>
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter.</p>
                                </div>
                                <div>
                                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" 
                                               class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                               required>
                                        <button type="button" onclick="togglePassword('new_password_confirmation', 'confirm_eye')" 
                                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                            <i id="confirm_eye" class="fa-solid fa-eye text-gray-400 hover:text-gray-600"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" 
                                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200">
                                    <i class="fa-solid fa-key mr-2"></i>
                                    Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePassword(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(iconId);
    
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
    } else {
        passwordInput.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
    }
}

function togglePekerjaanField() {
    const statusSelect = document.getElementById('status_pekerjaan');
    const pekerjaanField = document.getElementById('pekerjaan-field');
    const pekerjaanInput = document.getElementById('pekerjaan');
    
    if (statusSelect.value === 'sudah bekerja') {
        pekerjaanField.style.display = 'block';
        pekerjaanInput.required = true;
    } else {
        pekerjaanField.style.display = 'none';
        pekerjaanInput.required = false;
        pekerjaanInput.value = '';
    }
}
</script>
@endpush
@endsection
