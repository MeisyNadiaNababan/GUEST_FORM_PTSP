{{-- resources/views/partials/flash-message.blade.php --}}

@if (session('success'))
    <div id="flash-alert" class="flash-alert flash-success">
        <div class="flash-alert-left">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="flash-alert-close" onclick="closeFlashAlert()">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
@endif

@if (session('error'))
    <div id="flash-alert" class="flash-alert flash-error">
        <div class="flash-alert-left">
            <i class="bi bi-x-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" class="flash-alert-close" onclick="closeFlashAlert()">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
@endif

<style>
.flash-alert{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    padding:16px 20px;
    border-radius:12px;
    font-size:16px;
    margin-bottom:24px;
    animation:flashFadeIn .25s ease-out;
}

.flash-alert-left{
    display:flex;
    align-items:center;
    gap:10px;
}

.flash-success{
    background:#d9ede1;
    color:#1e5631;
}

.flash-success i.bi-check-circle-fill{
    color:#2f9e58;
    font-size:20px;
}

.flash-error{
    background:#fde2e1;
    color:#8a1c1c;
}

.flash-error i.bi-x-circle-fill{
    color:#e53935;
    font-size:20px;
}

.flash-alert-close{
    background:none;
    border:none;
    cursor:pointer;
    color:inherit;
    opacity:.6;
    font-size:15px;
    line-height:1;
}

.flash-alert-close:hover{
    opacity:1;
}

@keyframes flashFadeIn{
    from{ opacity:0; transform:translateY(-6px); }
    to{ opacity:1; transform:translateY(0); }
}
</style>

<script>
function closeFlashAlert(){
    const alertBox = document.getElementById('flash-alert');
    if (alertBox) {
        alertBox.style.transition = 'opacity .2s ease';
        alertBox.style.opacity = '0';
        setTimeout(() => alertBox.remove(), 200);
    }
}

// Auto hilang setelah 4 detik
setTimeout(() => {
    if (typeof closeFlashAlert === 'function') closeFlashAlert();
}, 4000);
</script>