<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - POS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #f1f3f5;
            font-family: 'Poppins', sans-serif;
        }
        .login-container {
            min-height: 100vh;
        }
        .login-card {
            border-radius: 16px;
        }
        .brand-side {
            background: linear-gradient(135deg, #194e87, #10689f);
            color: white;
        }
    </style>
</head>

<body>

<div class="container-fluid login-container d-flex align-items-center justify-content-center">
    <div class="row w-100 shadow login-card overflow-hidden" style="max-width: 900px;">

        <div class="col-md-6 d-none d-md-flex flex-column justify-content-center align-items-center brand-side p-5 text-center">
            <i class="bi bi-shop fs-1 mb-3"></i>
            <h2 class="fw-bold">PosOnline</h2>
            <p class="small opacity-75">Point of Sale System</p>

            <div class="mt-4 text-start">
                <p class="border-3 border-blue-400/45 p-3 rounded bg-blue-500/35"><i class="bi bi-lightning-charge-fill me-2"></i>Transaksi cepat</p>
                <p class="border-3 border-blue-400/45 p-3 rounded bg-blue-500/35"><i class="bi bi-graph-up-arrow me-2"></i>Laporan real-time</p>
                <p class="border-3 border-blue-400/45 p-3 rounded bg-blue-500/35"><i class="bi bi-shield-check me-2"></i>Stok otomatis</p>
            </div>
        </div>

        <div class="col-md-6 bg-white p-5">

            <div class="text-center mb-4">
                <i class="bi bi-shop fs-2 text-blue-800/90"></i>
                <h3 class="fw-bold mt-2">Daftar Akun</h3>
                <small class="text-muted">Buat akun baru untuk mulai transaksi</small>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 px-2"><i class="bi bi-person-fill text-[19px]"></i></span>
                        <input type="text" name="name" class="form-control p-2 border-start-0" required>
                    </div>
                </div>
                
                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 px-2"><i class="fas fa-envelope text-[19px]"></i></span>
                        <input type="email" name="email" class="form-control p-2 border-start-0" required>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 px-2"><i class="bi bi-lock-fill text-[19px]"></i></span>
                        <input id="password" type="password" name="password" class="form-control border-end-0 border-start-0" required>
                        <span id="togglePassword" class="input-group-text bg-transparent border-start-0 px-2" style="cursor: pointer;"><i class="bi bi-eye-fill text-[19px]"></i></span>
                    </div>
                </div>

                <!-- Button -->
                <button class="btn btn-success w-100 fw-semibold p-2 mt-3">
                    <i class="fas fa-arrow-right-to-bracket me-1"></i> Daftar
                </button>
            </form>

            <hr>

            <div class="text-center">
                <small>Sudah punya akun?</small><br>
                <a href="{{ route('login') }}" class="fw-semibold text-success">Login</a>
            </div>

        </div>

    </div>
</div>

<!-- scripts -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pw = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    if (pw && toggle) {
        toggle.addEventListener('click', function () {
            const isPwd = pw.getAttribute('type') === 'password';
            pw.setAttribute('type', isPwd ? 'text' : 'password');
            const icon = toggle.querySelector('i');
            if (icon) {
                icon.classList.toggle('bi-eye-fill');
                icon.classList.toggle('bi-eye-slash-fill');
            }
        });
    }
});
</script>

<!-- SweetAlert2 Toasts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const ToastS = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 1300,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});
const ToastE = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

document.addEventListener('DOMContentLoaded', function () {
    @if(session('success'))
        ToastS.fire({ icon: 'success', title: "{{ session('success') }}" });
    @endif

    @if(session('error'))
        ToastE.fire({ icon: 'error', title: "{{ session('error') }}" });
    @endif

    @if ($errors->any())
        let msgs = "";
        @foreach ($errors->all() as $err)
            msgs += "{{ $err }} ";
        @endforeach
        ToastE.fire({ icon: 'error', title: msgs });
    @endif

    @if(session('register_success'))
        const regPayload = @json(session('register_success'));
        if (regPayload) {
            ToastS.fire({ icon: regPayload.icon || 'success', title: regPayload.message || 'Registrasi berhasil' });
            const delayMs = Number(regPayload.delay) || 1500;
            setTimeout(() => {
                window.location.href = regPayload.redirect || '/login';
            }, delayMs);
        }
    @endif
});
</script>

</body>
</html>