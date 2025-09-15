@props(['alumniId', 'status', 'drawerId'])

<div class="flex space-x-2">
    <button onclick="openDrawer('{{ $drawerId }}')" 
            class="inline-flex items-center p-3 text-xs font-medium text-green-600 bg-green-100 rounded-md hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-colors duration-200"
            title="Lihat Detail">
        <i class="fa-solid fa-eye"></i>
    </button>
    
    <button onclick="openModal('modal-edit-alumni-{{ $alumniId }}')" 
            class="inline-flex items-center p-3 text-xs font-medium text-yellow-600 bg-yellow-100 rounded-md hover:bg-yellow-200 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-1 transition-colors duration-200"
            title="Edit Alumni">
        <i class="fa-solid fa-pen"></i>
    </button>
    
    <button onclick="deleteAlumni({{ $alumniId }})" 
            class="inline-flex items-center p-3 text-xs font-medium text-red-600 bg-red-100 rounded-md hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 transition-colors duration-200"
            title="Hapus Alumni">
        <i class="fa-solid fa-trash"></i>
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
                        location.reload();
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
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Alumni Ditolak',
                            text: data.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        location.reload();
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
    } else {
        const reason = prompt('Alasan penolakan (opsional):');
        if (reason !== null) {
            window.location.href = `/alumni-verification/${alumniId}/reject?reason=${encodeURIComponent(reason)}`;
        }
    }
}

// Modal functions
function openModal(modalId) {
    console.log('Opening modal:', modalId);
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        
        // Add event listeners for closing modal
        setupModalCloseEvents(modalId);
        
        // Ensure form submission works
        const form = modal.querySelector('form');
        if (form) {
            console.log('Form found in modal:', form.action);
            // Remove any existing event listeners to prevent conflicts
            form.onsubmit = null;
        }
    } else {
        console.error('Modal not found:', modalId);
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

function setupModalCloseEvents(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    
    // Close button with data-modal-hide attribute
    const closeButton = modal.querySelector(`[data-modal-hide="${modalId}"]`);
    if (closeButton) {
        closeButton.onclick = function() {
            closeModal(modalId);
        };
    }
    
    // Click outside to close
    modal.onclick = function(e) {
        if (e.target === modal) {
            closeModal(modalId);
        }
    };
    
    // ESC key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal(modalId);
        }
    });
}

function deleteAlumni(alumniId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Hapus Alumni?',
            text: 'Data alumni akan dihapus permanen dan tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/alumni/${alumniId}`, {
                    method: 'DELETE',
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
                        location.reload();
                    } else {
                        Swal.fire('Error!', data.message || 'Terjadi kesalahan', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data', 'error');
                });
            }
        });
    } else {
        if (confirm('Hapus alumni ini? Data akan dihapus permanen.')) {
            window.location.href = `/alumni/${alumniId}/delete`;
        }
    }
}
</script>
