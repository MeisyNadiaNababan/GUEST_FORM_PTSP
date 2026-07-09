document.addEventListener('DOMContentLoaded', function () {
    const step1 = document.getElementById('formStep1');
    const step2 = document.getElementById('formStep2');
    const step1Notice = document.getElementById('formStep1Notice');

    const stepCircle1 = document.querySelector('#stepIndicator1 .step-circle');
    const stepCircle2 = document.querySelector('#stepIndicator2 .step-circle');
    const stepLabel1  = document.querySelector('#stepIndicator1 .step-label');
    const stepLabel2  = document.querySelector('#stepIndicator2 .step-label');

    const fields = ['nama', 'tanggal_waktu', 'no_telepon', 'alamat', 'bertemu_dengan', 'keperluan'];

    function clearErrors() {
        fields.forEach(name => {
            const input = document.getElementById(name);
            const err   = document.getElementById('err_' + name);
            if (input) input.classList.remove('is-invalid');
            if (err) err.textContent = '';
        });
    }

    function showError(name, message) {
        const input = document.getElementById(name);
        const err   = document.getElementById('err_' + name);
        if (input) input.classList.add('is-invalid');
        if (err) err.textContent = message;
    }

    function validateStep1() {
        clearErrors();
        let valid = true;

        const required = {
            nama: 'Nama wajib diisi.',
            tanggal_waktu: 'Hari, tanggal & waktu wajib diisi.',
            no_telepon: 'Nomor telepon wajib diisi.',
            alamat: 'Alamat wajib diisi.',
            bertemu_dengan: 'Kolom bertemu dengan wajib diisi.',
            keperluan: 'Keperluan wajib diisi.',
        };

        Object.entries(required).forEach(([name, message]) => {
            const input = document.getElementById(name);
            if (!input || !input.value.trim()) {
                showError(name, message);
                valid = false;
            }
        });

        if (!valid) {
            const firstInvalid = document.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
        }

        return valid;
    }

    function formatTanggalIndo(value) {
        if (!value) return '-';
        const d = new Date(value);
        const hariArr  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanArr = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const jam = String(d.getHours()).padStart(2, '0');
        const mnt = String(d.getMinutes()).padStart(2, '0');
        return `${hariArr[d.getDay()]}, ${d.getDate()} ${bulanArr[d.getMonth()]} ${d.getFullYear()} - ${jam}:${mnt} WIB`;
    }

    function fillRingkasan() {
        document.getElementById('ring_nama').textContent          = document.getElementById('nama').value || '-';
        document.getElementById('ring_tanggal_waktu').textContent = formatTanggalIndo(document.getElementById('tanggal_waktu').value);
        document.getElementById('ring_no_telepon').textContent    = document.getElementById('no_telepon').value || '-';
        document.getElementById('ring_instansi').textContent      = document.getElementById('instansi_perusahaan').value || '-';
        document.getElementById('ring_bertemu').textContent       = document.getElementById('bertemu_dengan').value || '-';
        document.getElementById('ring_alamat').textContent        = document.getElementById('alamat').value || '-';
        document.getElementById('ring_keperluan').textContent     = document.getElementById('keperluan').value || '-';
    }

    function goToStep2() {
        fillRingkasan();
        step1.classList.add('d-none');
        step1Notice?.classList.add('d-none');
        step2.classList.remove('d-none');
        stepCircle1.classList.add('done');
        stepCircle2.classList.add('active');
        stepLabel2.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function goToStep1() {
        step2.classList.add('d-none');
        step1.classList.remove('d-none');
        step1Notice?.classList.remove('d-none');
        stepCircle2.classList.remove('active');
        stepLabel2.classList.remove('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.getElementById('btnLanjut')?.addEventListener('click', function () {
        if (validateStep1()) {
            goToStep2();
        }
    });

    document.getElementById('btnKembali')?.addEventListener('click', goToStep1);

    // Jika server mengembalikan error validasi, otomatis balik ke step 1
    if (document.querySelector('.alert-danger')) {
        goToStep1();
    }
});
