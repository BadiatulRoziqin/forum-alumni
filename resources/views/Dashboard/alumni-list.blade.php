@extends('layouts.dashboard-layouts')

@section('content')
    <div class="">
        <h1 class="text-2xl font-bold text-gray-800 mt-4 mb-2 text-center sm:hidden block">Daftar Alumni</h1>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                @foreach($errors->all() as $error)
                    <span class="block sm:inline">{{ $error }}</span>
                @endforeach
            </div>
        @endif

        <div class="flex mb-4 md:flex-row flex-col md:items-center items-end justify-between gap-2">
            <div class="flex items-center gap-4 md:w-auto w-full">
                <div class="bg-blue-50 border md:w-auto w-full border-blue-200 rounded-lg px-3 py-2">
                    <div class="flex items-center">
                        <i class="fas fa-users text-blue-600 mr-2"></i>
                        <span class="text-sm text-blue-800">
                            <strong>Total Alumni:</strong>
                        </span>
                    </div>
                    <div class="text-blue-800 ml-6 text-sm">
                        <span class="text-green-700 font-medium">{{ $alumni->where('status', 'approved')->count() }} Disetujui</span> • 
                        <span class="text-yellow-700 font-medium">{{ $alumni->where('status', 'pending')->count() }} Pending</span> • 
                        <span class="text-red-700 font-medium">{{ $alumni->where('status', 'rejected')->count() }} Ditolak</span>
                    </div>
                </div>
            </div>

            <x-fragments.modal-button target="modal-add-alumni" variant="emerald">
                <i class="fa-solid fa-plus mr-2"></i>
                Tambah Alumni
            </x-fragments.modal-button>
        </div>

        <x-reusable-table 
            :searchBar="true" 
            :truncate="true" 
            :headers="['No', 'Avatar', 'Nama', 'Email', 'Angkatan', 'No HP', 'Status Pekerjaan', 'Status Approval']" 
            :data="$alumniData" 
            :columns="[
                fn($row, $i) => $i + 1,
                fn($row) => $row['avatar'],
                fn($row) => $row['name'],
                fn($row) => $row['email'],
                fn($row) => $row['angkatan'],
                fn($row) => $row['no_hp'],
                fn($row) => $row['status_pekerjaan'],
                fn($row) => $row['status_badge'],
            ]"
            :showActions="true" 
            :actionButtons="fn($row) => view('components.alumni-action-buttons', [
                'alumniId' => $row['id'],
                'status' => $row['status'],
                'drawerId' => 'drawer-detail-alumni-' . $row['id'],
            ])"
            :autoFilter="[
                7 => 'Status',
            ]" 
            :filterOptions="[
                7 => [
                    'Semua' => 'Semua',
                    'approved' => 'Disetujui', 
                    'pending' => 'Pending',
                    'rejected' => 'Ditolak'
                ]
            ]"
            :filterPlaceholder="'Semua'" />
    </div>

    {{-- Detail Drawers for each Alumni --}}
    @foreach ($alumniData as $alumni)
        <x-drawer-layout id="drawer-detail-alumni-{{ $alumni['id'] }}"
            title="Detail Alumni: {{ $alumni['name'] }}"
            description="Informasi lengkap tentang alumni {{ $alumni['name'] }}">
            <div class="space-y-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-4">Informasi Alumni</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Nama:</p>
                            <p class="font-medium">{{ $alumni['name'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email:</p>
                            <p class="font-medium">{{ $alumni['email'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Angkatan:</p>
                            <p class="font-medium">{{ $alumni['angkatan'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">No HP:</p>
                            <p class="font-medium">{{ $alumni['no_hp'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status Pekerjaan:</p>
                            <p class="font-medium">{{ $alumni['status_pekerjaan'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status Approval:</p>
                            <p class="font-medium">{!! $alumni['status_badge'] !!}</p>
                        </div>
                    </div>
                </div>

                @if($alumni['alumni_profile'])
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold mb-4">Detail Profil</h3>
                        <div class="space-y-3">
                            @if($alumni['alumni_profile']->pekerjaan)
                                <div>
                                    <p class="text-sm text-gray-600">Pekerjaan:</p>
                                    <p class="font-medium">{{ $alumni['alumni_profile']->pekerjaan }}</p>
                                </div>
                            @endif
                            @if($alumni['alumni_profile']->foto)
                                <div>
                                    <p class="text-sm text-gray-600">Foto Profil:</p>
                                    <img src="{{ asset('storage/' . $alumni['alumni_profile']->foto) }}" 
                                         alt="Foto {{ $alumni['name'] }}" 
                                         class="w-24 h-24 rounded-lg object-cover border">
                                </div>
                            @endif
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Bergabung:</p>
                                <p class="font-medium">{{ $alumni['created_at']->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($alumni['status'] === 'pending')
                    <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                        <h3 class="text-lg font-semibold mb-4 text-yellow-800">Aksi Verifikasi</h3>
                        <div class="flex space-x-3">
                            <button onclick="quickApprove({{ $alumni['id'] }})" 
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-check mr-2"></i>
                                Setujui Alumni
                            </button>
                            <button onclick="quickReject({{ $alumni['id'] }})" 
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                <i class="fas fa-times mr-2"></i>
                                Tolak Alumni
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </x-drawer-layout>
    @endforeach

    {{-- Add Alumni Modal --}}
    <x-fragments.form-modal id="modal-add-alumni" title="Tambah Alumni Baru" action="{{ route('alumni.store') }}">
        <div class="grid grid-cols-2 gap-4">
            <x-fragments.text-field label="Nama Lengkap" name="name" 
                placeholder="Masukkan nama lengkap" :required="true" />
            <x-fragments.text-field label="Email" name="email" type="email" 
                placeholder="Masukkan email" :required="true" />
        </div>
        <x-fragments.text-field label="Password" name="password" type="password" 
            placeholder="Masukkan password" :required="true" class="mt-4" />
        <div class="grid grid-cols-2 gap-4 mt-4">
            <x-fragments.text-field label="No HP" name="no_hp" 
                placeholder="Masukkan nomor HP" :required="true" />
            <x-fragments.text-field label="Angkatan" name="angkatan" 
                placeholder="Contoh: Batch 1" :required="true" />
        </div>
        <div class="grid grid-cols-2 gap-4 mt-4">
            <x-fragments.select-field label="Status Pekerjaan" name="status_pekerjaan" 
                :options="['belum bekerja' => 'Belum Bekerja', 'sudah bekerja' => 'Sudah Bekerja']"
                :required="true" onchange="togglePekerjaanField('add')" />
            <div id="pekerjaan-field-add" style="display: none;">
                <x-fragments.text-field label="Pekerjaan" name="pekerjaan" 
                    placeholder="Masukkan pekerjaan" :required="true" />
            </div>
        </div>
    </x-fragments.form-modal>

    {{-- Edit Alumni Modals --}}
    @foreach ($alumniData as $alumni)
        <x-fragments.form-modal id="modal-edit-alumni-{{ $alumni['id'] }}" title="Edit Data Alumni"
            action="{{ route('alumni.update', $alumni['id']) }}" method="PUT">
            <div class="grid grid-cols-2 gap-4">
                <x-fragments.text-field label="Nama Lengkap" name="name" value="{{ $alumni['name'] }}"
                    placeholder="Masukkan nama lengkap" :required="true" />
                <x-fragments.text-field label="Email" name="email" type="email" value="{{ $alumni['email'] }}"
                    placeholder="Masukkan email" :required="true" />
            </div>
            <div class="grid grid-cols-2 gap-4 mt-4">
                <x-fragments.text-field label="No HP" name="no_hp" value="{{ $alumni['no_hp'] }}"
                    placeholder="Masukkan nomor HP" :required="true" />
                <x-fragments.text-field label="Angkatan" name="angkatan" value="{{ $alumni['angkatan'] }}"
                    placeholder="Contoh: Batch 1" :required="true" />
            </div>
            <div class="grid grid-cols-2 gap-4 mt-4">
                <x-fragments.select-field label="Status Pekerjaan" name="status_pekerjaan" 
                    :options="['belum bekerja' => 'Belum Bekerja', 'sudah bekerja' => 'Sudah Bekerja']"
                    value="{{ $alumni['alumni_profile']->status ?? 'belum bekerja' }}" :required="true" 
                    onchange="togglePekerjaanFieldEdit(this, '{{ $alumni['id'] }}')" />
                <div id="pekerjaan-field-edit-{{ $alumni['id'] }}" style="display: {{ ($alumni['alumni_profile']->status ?? 'belum bekerja') == 'sudah bekerja' ? 'block' : 'none' }};">
                    <x-fragments.text-field label="Pekerjaan" name="pekerjaan" 
                        value="{{ $alumni['alumni_profile']->pekerjaan ?? '' }}"
                        placeholder="Masukkan pekerjaan" :required="true" />
                </div>
            </div>
            <div class="mt-4">
                <x-fragments.select-field label="Status Approval" name="status" 
                    :options="['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']"
                    value="{{ $alumni['status'] }}" :required="true" />
            </div>
        </x-fragments.form-modal>
    @endforeach

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

// Toggle Password Visibility Function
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

// Toggle Pekerjaan Field Function
function togglePekerjaanField(formType) {
    console.log('togglePekerjaanField called with formType:', formType);
    
    const pekerjaanField = document.getElementById(`pekerjaan-field-${formType}`);
    console.log('pekerjaanField found:', pekerjaanField);
    
    if (formType === 'add') {
        const addStatusSelect = document.querySelector('#modal-add-alumni [name="status_pekerjaan"]');
        console.log('addStatusSelect:', addStatusSelect, 'value:', addStatusSelect?.value);
        
        if (addStatusSelect && pekerjaanField) {
            if (addStatusSelect.value === 'sudah bekerja') {
                pekerjaanField.style.display = 'block';
                pekerjaanField.querySelector('input').required = true;
            } else {
                pekerjaanField.style.display = 'none';
                pekerjaanField.querySelector('input').required = false;
                pekerjaanField.querySelector('input').value = '';
            }
        }
    } else {
        // For edit forms - get the select element that triggered this function
        const currentSelect = event.target;
        console.log('currentSelect:', currentSelect, 'value:', currentSelect?.value);
        
        if (currentSelect && pekerjaanField) {
            if (currentSelect.value === 'sudah bekerja') {
                pekerjaanField.style.display = 'block';
                const inputField = pekerjaanField.querySelector('input');
                if (inputField) {
                    inputField.required = true;
                }
                console.log('Showing pekerjaan field');
            } else {
                pekerjaanField.style.display = 'none';
                const inputField = pekerjaanField.querySelector('input');
                if (inputField) {
                    inputField.required = false;
                    inputField.value = '';
                }
                console.log('Hiding pekerjaan field');
            }
        }
    }
}

// Separate function for edit forms
function togglePekerjaanFieldEdit(selectElement, alumniId) {
    console.log('togglePekerjaanFieldEdit called with alumniId:', alumniId);
    console.log('selectElement value:', selectElement.value);
    
    const pekerjaanField = document.getElementById(`pekerjaan-field-edit-${alumniId}`);
    console.log('pekerjaanField found:', pekerjaanField);
    
    if (pekerjaanField) {
        if (selectElement.value === 'sudah bekerja') {
            pekerjaanField.style.display = 'block';
            const inputField = pekerjaanField.querySelector('input');
            if (inputField) {
                inputField.required = true;
            }
            console.log('Showing pekerjaan field for edit');
        } else {
            pekerjaanField.style.display = 'none';
            const inputField = pekerjaanField.querySelector('input');
            if (inputField) {
                inputField.required = false;
                inputField.value = '';
            }
            console.log('Hiding pekerjaan field for edit');
        }
    }
}

// Close Modal Function
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

// Open Modal Function
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }
}

// Event listeners for modal close functionality
document.addEventListener('DOMContentLoaded', function() {
    // Close modal when clicking X button
    document.querySelectorAll('[data-modal-hide]').forEach(button => {
        button.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal-hide');
            closeModal(modalId);
        });
    });

    // Close modal when clicking outside modal content
    document.querySelectorAll('[id^="modal-"]').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this.id);
            }
        });
    });

    // Close modal when pressing Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('[id^="modal-"].flex');
            if (openModal) {
                closeModal(openModal.id);
            }
        }
    });
});

// Delete Alumni Function
function deleteAlumni(alumniId) {
    Swal.fire({
        title: 'Hapus Alumni?',
        text: "Data alumni akan dihapus permanen dan tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/alumni/${alumniId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Berhasil!', data.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', data.message || 'Gagal menghapus alumni', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data', 'error');
            });
        }
    });
}


</script>
@endpush
@endsection
