@props(['alumniId', 'status', 'drawerId'])

<div class="flex space-x-2">
    @if($status === 'pending')
        <button onclick="quickApprove({{ $alumniId }})" 
                class="inline-flex items-center p-3 text-xs font-medium text-green-600 bg-green-100 rounded-md hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-colors duration-200"
                title="Setujui Alumni">
            <i class="fas fa-check"></i>
        </button>
        <button onclick="quickReject({{ $alumniId }})" 
                class="inline-flex items-center p-3 text-xs font-medium text-red-600 bg-red-100 rounded-md hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 transition-colors duration-200"
                title="Tolak Alumni">
            <i class="fas fa-times"></i>
        </button>
    @endif
    
    <button onclick="openDrawer('{{ $drawerId }}')" 
            class="inline-flex items-center p-3 text-xs font-medium text-green-600 bg-green-100 rounded-md hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-colors duration-200"
            title="Lihat Detail">
        <i class="fa-solid fa-eye"></i>
    </button>
</div>

<script>
function openDrawer(drawerId) {
    const drawer = document.getElementById(drawerId);
    if (drawer) {
        drawer.classList.remove('translate-x-full');
        drawer.classList.add('translate-x-0');
        document.body.classList.add('overflow-hidden');
    }
}

function quickApprove(alumniId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Setujui Alumni?',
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
                .then(response => {
                    if (response.redirected) {
                        // Handle redirect response
                        window.location.href = response.url;
                    } else {
                        return response.json();
                    }
                })
                .then(data => {
                    if (data && data.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        location.reload();
                    } else if (data && !data.success) {
                        Swal.fire('Error!', data.error || 'Terjadi kesalahan', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error!', 'Terjadi kesalahan saat memproses permintaan', 'error');
                });
            }
        });
    } else {
        if (confirm('Setujui alumni ini?')) {
            window.location.href = `/alumni-verification/${alumniId}/approve`;
        }
    }
}

function quickReject(alumniId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Tolak Alumni?',
            input: 'textarea',
            inputLabel: 'Alasan Penolakan (Opsional)',
            inputPlaceholder: 'Berikan alasan mengapa registrasi ditolak...',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/alumni-verification/${alumniId}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ reason: result.value || '' })
                })
                .then(response => {
                    if (response.redirected) {
                        // Handle redirect response
                        window.location.href = response.url;
                    } else {
                        return response.json();
                    }
                })
                .then(data => {
                    if (data && data.success) {
                        Swal.fire({
                            title: 'Alumni Ditolak',
                            text: data.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        location.reload();
                    } else if (data && !data.success) {
                        Swal.fire('Error!', data.error || 'Terjadi kesalahan', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error!', 'Terjadi kesalahan saat memproses permintaan', 'error');
                });
            }
        });
    } else {
        const reason = prompt('Alasan penolakan (opsional):');
        if (reason !== null) {
            window.location.href = `/alumni-verification/${alumniId}/reject?reason=${encodeURIComponent(reason)}`;
        }
    }
}
</script>
