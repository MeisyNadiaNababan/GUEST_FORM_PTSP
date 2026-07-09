document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function showAlert(type, message) {
        const container = document.getElementById('alertContainer');
        if (!container) return;
        container.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        setTimeout(() => container.innerHTML = '', 3000);
    }

    document.querySelectorAll('.btn-toggle-status').forEach(btn => {
        btn.addEventListener('click', function () {
            const url = this.dataset.url;
            const originalHtml = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    const isSudah = data.new_status === 'sudah_ditangani';
                    this.classList.remove('sudah', 'belum');
                    this.classList.add(isSudah ? 'sudah' : 'belum');
                    this.innerHTML = `<i class="bi ${isSudah ? 'bi-check-circle' : 'bi-clock'}"></i> ${data.status_label}`;
                    showAlert('success', 'Status tamu berhasil diperbarui.');
                } else {
                    this.innerHTML = originalHtml;
                    showAlert('danger', 'Gagal memperbarui status.');
                }
            })
            .catch(() => {
                this.innerHTML = originalHtml;
                showAlert('danger', 'Terjadi kesalahan pada server.');
            })
            .finally(() => { this.disabled = false; });
        });
    });
});
