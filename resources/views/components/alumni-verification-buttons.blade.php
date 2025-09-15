@props(['alumniId', 'status', 'drawerId'])

<div class="flex space-x-2">
    @if($status === 'pending')
        <button id="approve-btn-{{ $alumniId }}" onclick="quickApprove({{ $alumniId }})" 
                class="inline-flex items-center p-3 text-xs font-medium text-green-600 bg-green-100 rounded-md hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                title="Setujui Alumni">
            <i class="fas fa-check" id="approve-icon-{{ $alumniId }}"></i>
            <i class="fas fa-spinner fa-spin" id="approve-loading-{{ $alumniId }}" style="display: none;"></i>
        </button>
        <button id="reject-btn-{{ $alumniId }}" onclick="quickReject({{ $alumniId }})" 
                class="inline-flex items-center p-3 text-xs font-medium text-red-600 bg-red-100 rounded-md hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                title="Tolak Alumni">
            <i class="fas fa-times" id="reject-icon-{{ $alumniId }}"></i>
            <i class="fas fa-spinner fa-spin" id="reject-loading-{{ $alumniId }}" style="display: none;"></i>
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
    console.log('quickApprove called for alumni ID:', alumniId);
    
    // Show loading state
    showLoadingState(alumniId, 'approve');
    
    fetch(`/alumni-verification/${alumniId}/approve`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        console.log('Response received:', response);
        hideLoadingState(alumniId, 'approve');
        
        if (response.redirected) {
            console.log('Response redirected, going to:', response.url);
            window.location.href = response.url;
            return;
        }
        
        if (!response.ok) {
            console.error('Response not OK:', response.status, response.statusText);
            showNotificationDrawer('error', 'Kesalahan Server', `Server mengembalikan error: ${response.status}`);
            return;
        }
        
        return response.json();
    })
    .then(data => {
        console.log('Data received:', data);
        
        if (data) {
            if (data.success) {
                console.log('Success! Showing success modal');
                showNotificationModal('success', 'Alumni Disetujui', 'Alumni berhasil disetujui dan dapat mengakses forum.');
                updateRowStatus(alumniId, 'approved');
            } else {
                console.log('Failed! Showing error modal');
                showNotificationModal('error', 'Gagal Menyetujui', data.error || data.message || 'Terjadi kesalahan saat menyetujui alumni.');
            }
        } else {
            console.log('No data received, showing default success');
            showNotificationModal('success', 'Alumni Disetujui', 'Alumni berhasil disetujui dan dapat mengakses forum.');
            updateRowStatus(alumniId, 'approved');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        hideLoadingState(alumniId, 'approve');
        showNotificationModal('error', 'Kesalahan Sistem', 'Terjadi kesalahan saat memproses permintaan: ' + error.message);
    });
}

function quickReject(alumniId) {
    console.log('quickReject called for alumni ID:', alumniId);
    
    // Show loading state
    showLoadingState(alumniId, 'reject');
    
    fetch(`/alumni-verification/${alumniId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ reason: '' })
    })
    .then(response => {
        console.log('Reject response received:', response);
        hideLoadingState(alumniId, 'reject');
        
        if (response.redirected) {
            console.log('Response redirected, going to:', response.url);
            window.location.href = response.url;
            return;
        }
        
        if (!response.ok) {
            console.error('Response not OK:', response.status, response.statusText);
            showNotificationDrawer('error', 'Kesalahan Server', `Server mengembalikan error: ${response.status}`);
            return;
        }
        
        return response.json();
    })
    .then(data => {
        console.log('Reject data received:', data);
        
        if (data) {
            if (data.success) {
                console.log('Success! Showing reject success modal');
                showNotificationModal('success', 'Alumni Ditolak', 'Alumni berhasil ditolak.');
                updateRowStatus(alumniId, 'rejected');
            } else {
                console.log('Failed! Showing reject error modal');
                showNotificationModal('error', 'Gagal Menolak', data.error || data.message || 'Terjadi kesalahan saat menolak alumni.');
            }
        } else {
            console.log('No data received, showing default reject success');
            showNotificationModal('success', 'Alumni Ditolak', 'Alumni berhasil ditolak.');
            updateRowStatus(alumniId, 'rejected');
        }
    })
    .catch(error => {
        console.error('Reject fetch error:', error);
        hideLoadingState(alumniId, 'reject');
        showNotificationModal('error', 'Kesalahan Sistem', 'Terjadi kesalahan saat memproses permintaan: ' + error.message);
    });
}

// Loading state functions
function showLoadingState(alumniId, action) {
    const btn = document.getElementById(`${action}-btn-${alumniId}`);
    const icon = document.getElementById(`${action}-icon-${alumniId}`);
    const loading = document.getElementById(`${action}-loading-${alumniId}`);
    
    if (btn && icon && loading) {
        btn.disabled = true;
        icon.style.display = 'none';
        loading.style.display = 'inline-block';
    }
}

function hideLoadingState(alumniId, action) {
    const btn = document.getElementById(`${action}-btn-${alumniId}`);
    const icon = document.getElementById(`${action}-icon-${alumniId}`);
    const loading = document.getElementById(`${action}-loading-${alumniId}`);
    
    if (btn && icon && loading) {
        btn.disabled = false;
        icon.style.display = 'inline-block';
        loading.style.display = 'none';
    }
}

// Update row status after successful action
function updateRowStatus(alumniId, newStatus) {
    // Find the row and update the status badge
    const statusCell = document.querySelector(`[data-alumni-id="${alumniId}"] .status-badge`);
    if (statusCell) {
        if (newStatus === 'approved') {
            statusCell.innerHTML = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Disetujui</span>';
        } else if (newStatus === 'rejected') {
            statusCell.innerHTML = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Ditolak</span>';
        }
    }
    
    // Hide the action buttons since alumni is no longer pending
    const actionButtons = document.querySelector(`[data-alumni-id="${alumniId}"] .verification-buttons`);
    if (actionButtons) {
        actionButtons.style.display = 'none';
    }
}

// Modal notification functions (similar to login success modal)
function showNotificationModal(type, title, message) {
    console.log('Showing notification modal:', type, title, message);
    
    // Remove any existing modal
    const existingModal = document.getElementById('notification-modal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Create modal overlay
    const modal = document.createElement('div');
    modal.id = 'notification-modal';
    modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 9999; opacity: 0; transition: opacity 0.3s ease-in-out;';
    
    const iconClass = type === 'success' ? 'text-green-600' : 'text-red-600';
    const iconBg = type === 'success' ? 'bg-green-100' : 'bg-red-100';
    const buttonColor = type === 'success' ? 'bg-red-600 hover:bg-red-700' : 'bg-red-600 hover:bg-red-700';
    
    modal.innerHTML = `
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 transform scale-95 transition-transform duration-300" id="modal-content">
            <div class="p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full ${iconBg} mb-4">
                    <i class="fas ${type === 'success' ? 'fa-check' : 'fa-times'} text-2xl ${iconClass}"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">${title}</h3>
                <p class="text-gray-600 mb-6">${message}</p>
                <button onclick="closeNotificationModal()" 
                        class="px-6 py-2 ${buttonColor} text-white rounded-md font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    OK
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Animate in immediately
    requestAnimationFrame(() => {
        modal.style.opacity = '1';
        const content = document.getElementById('modal-content');
        if (content) {
            content.style.transform = 'scale(1)';
        }
    });
    
    // Auto close after 3 seconds (optimized timing)
    setTimeout(() => {
        closeNotificationModal();
    }, 3000);
}

function closeNotificationModal() {
    const modal = document.getElementById('notification-modal');
    if (modal) {
        modal.style.opacity = '0';
        const content = document.getElementById('modal-content');
        if (content) {
            content.style.transform = 'scale(0.95)';
        }
        setTimeout(() => {
            if (modal.parentNode) {
                modal.remove();
            }
        }, 300);
    }
}

// Test function to verify modal works
function testNotificationModal() {
    showNotificationModal('success', 'Test Berhasil', 'Modal notifikasi berfungsi dengan baik!');
}
</script>
