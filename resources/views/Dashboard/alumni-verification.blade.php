@extends('layouts.dashboard-layouts')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="">
        <h1 class="text-2xl font-bold text-gray-800 mt-4 mb-2 text-center sm:hidden block">Verifikasi Alumni</h1>
        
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
                        <span class="text-green-700 font-medium">{{ \App\Models\User::where('role', 'alumni')->where('status', 'approved')->count() }} Disetujui</span> • 
                        <span class="text-yellow-700 font-medium">{{ \App\Models\User::where('role', 'alumni')->where('status', 'pending')->count() }} Pending</span> • 
                        <span class="text-red-700 font-medium">{{ \App\Models\User::where('role', 'alumni')->where('status', 'rejected')->count() }} Ditolak</span>
                    </div>
                </div>
            </div>
        </div>

        <x-reusable-table 
            :searchBar="true" 
            :truncate="true" 
            :headers="['No', 'Avatar', 'Email', 'Angkatan', 'No HP', 'Status Pekerjaan', 'Status Approval']" 
            :data="$alumniData" 
            :columns="[
                fn($row, $i) => $i + 1,
                fn($row) => $row['avatar'],
                fn($row) => $row['email'],
                fn($row) => $row['angkatan'],
                fn($row) => $row['no_hp'],
                fn($row) => $row['status_pekerjaan'],
                fn($row) => $row['status_badge'],
            ]"
            :showActions="true" 
            :actionButtons="fn($row) => view('components.alumni-verification-buttons', [
                'alumniId' => $row['id'],
                'status' => $row['status'],
                'drawerId' => 'drawer-detail-alumni-' . $row['id'],
            ])"
            :autoFilter="[
                6 => 'Status',
            ]" 
            :filterOptions="[
                6 => [
                    'Semua' => 'Semua',
                    'approved' => 'Disetujui', 
                    'pending' => 'Pending',
                    'rejected' => 'Ditolak'
                ]
            ]"
            :filterPlaceholder="'Semua'" />
    </div>

    <!-- Detail Drawers -->
    @foreach ($alumniData as $alumni)
        <x-drawer-layout id="drawer-detail-alumni-{{ $alumni['id'] }}" 
                        title="Detail Alumni - {{ $alumni['name'] }}">
            <div class="space-y-6">
                <!-- Profile Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-4 text-gray-800">Informasi Profil</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Nama Lengkap</label>
                            <p class="font-medium">{{ $alumni['name'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email</label>
                            <p class="font-medium">{{ $alumni['email'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">No HP</label>
                            <p class="font-medium">{{ $alumni['no_hp'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Angkatan</label>
                            <p class="font-medium">{{ $alumni['angkatan'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status Pekerjaan</label>
                            <p class="font-medium">{{ $alumni['status_pekerjaan'] }}</p>
                        </div>
                        @if($alumni['alumni_profile'] && $alumni['alumni_profile']->pekerjaan)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Pekerjaan</label>
                                <p class="font-medium">{{ $alumni['alumni_profile']->pekerjaan }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Registration Info -->
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                    <div class="flex items-center">
                        <i class="fas fa-calendar text-blue-600 mr-2"></i>
                        <span class="text-sm text-blue-800">
                            <strong>Tanggal Registrasi:</strong>
                        </span>
                    </div>
                    <div class="ml-6">
                        <p class="font-medium">{{ $alumni['created_at']->format('d M Y, H:i') }}</p>
                    </div>
                </div>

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
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Tolak Registrasi Alumni
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Anda akan menolak registrasi <strong id="alumniName"></strong>. Alumni akan menerima email notifikasi.
                            </p>
                        </div>
                        <div class="mt-4">
                            <label for="rejectReason" class="block text-sm font-medium text-gray-700">Alasan Penolakan (Opsional)</label>
                            <textarea id="rejectReason" rows="3" 
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm" 
                                      placeholder="Berikan alasan mengapa registrasi ditolak..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" onclick="confirmReject()" 
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Tolak Registrasi
                </button>
                <button type="button" onclick="closeRejectModal()" 
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let currentAlumniId = null;

function approveAlumni(alumniId) {
    Swal.fire({
        title: 'Setujui Registrasi?',
        text: 'Alumni akan menerima email notifikasi dan dapat mengakses forum.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/alumni-verification/${alumniId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Remove the alumni card from the list
                    document.getElementById(`alumni-${alumniId}`).remove();
                    
                    // Update counter
                    updatePendingCounter();
                } else {
                    Swal.fire('Error!', data.error || 'Terjadi kesalahan', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', 'Terjadi kesalahan saat memproses permintaan', 'error');
            });
        }
    });
}

function openRejectModal(alumniId, alumniName) {
    currentAlumniId = alumniId;
    document.getElementById('alumniName').textContent = alumniName;
    document.getElementById('rejectReason').value = '';
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    currentAlumniId = null;
    document.getElementById('rejectModal').classList.add('hidden');
}

function confirmReject() {
    if (!currentAlumniId) return;
    
    const reason = document.getElementById('rejectReason').value;
    
    fetch(`/alumni-verification/${currentAlumniId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Registrasi Ditolak',
                text: data.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            
            // Remove the alumni card from the list
            document.getElementById(`alumni-${currentAlumniId}`).remove();
            
            // Update counter
            updatePendingCounter();
            
            closeRejectModal();
        } else {
            Swal.fire('Error!', data.error || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error!', 'Terjadi kesalahan saat memproses permintaan', 'error');
    });
}

function updatePendingCounter() {
    const remainingCards = document.querySelectorAll('[id^="alumni-"]').length;
    const counter = document.querySelector('.bg-yellow-100');
    if (counter) {
        counter.textContent = `${remainingCards} Menunggu Verifikasi`;
    }
    
    // Show empty state if no more pending alumni
    if (remainingCards === 0) {
        location.reload();
    }
}

// Close modal when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>
@endpush
@endsection
