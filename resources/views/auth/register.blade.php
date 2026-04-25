<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sistem Cuti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/flatly/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #2c3e50 0%, #18bc9c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.3);
            overflow: hidden;
        }
        .card-left {
            background: linear-gradient(160deg, #2c3e50 0%, #18bc9c 100%);
            padding: 50px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card-right { padding: 40px 35px; }
        .form-control {
            border-radius: 8px;
            padding: 11px 14px;
            border: 1.5px solid #e0e6ed;
            font-size: .92rem;
            transition: all .2s;
        }
        .form-control:focus {
            border-color: #18bc9c;
            box-shadow: 0 0 0 3px rgba(24,188,156,.15);
        }
        .input-group-text {
            border-radius: 8px 0 0 8px;
            background: #f8fafc;
            border: 1.5px solid #e0e6ed;
            border-right: none;
            color: #636e72;
        }
        .input-group .form-control { border-radius: 0 8px 8px 0; border-left: none; }
        .btn-register {
            background: linear-gradient(135deg, #18bc9c, #2c3e50);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: .5px;
            transition: all .3s;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(24,188,156,.4);
        }
        .password-strength { height: 4px; border-radius: 2px; transition: all .3s; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeInUp .5s ease both; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8 fade-in">
            <div class="card">
                <div class="row g-0">

                    {{-- Left Panel --}}
                    <div class="col-md-5 card-left">
                        <div class="text-center">
                            <div class="bg-white bg-opacity-10 rounded-circle d-inline-flex p-4 mb-4">
                                <i class="bi bi-person-plus text-white" style="font-size:2.5rem"></i>
                            </div>
                            <h3 class="text-white fw-bold mb-2">Daftar Akun</h3>
                            <p class="text-white-50 mb-4">Bergabung dan kelola pengajuan cuti Anda dengan mudah</p>
                            <hr class="border-white border-opacity-25">
                            <div class="text-white-50 small mt-3">
                                <i class="bi bi-check-circle me-2"></i>Gratis & mudah digunakan
                            </div>
                            <div class="text-white-50 small mt-2">
                                <i class="bi bi-check-circle me-2"></i>Ajukan cuti kapan saja
                            </div>
                            <div class="text-white-50 small mt-2">
                                <i class="bi bi-check-circle me-2"></i>Notifikasi status real-time
                            </div>
                        </div>
                    </div>

                    {{-- Right Panel --}}
                    <div class="col-md-7 card-right">
                        <h5 class="fw-bold mb-1">Buat Akun Baru</h5>
                        <p class="text-muted small mb-4">Isi data di bawah untuk mendaftar sebagai pegawai</p>

                        @if($errors->any())
                        <div class="alert alert-danger d-flex align-items-center gap-2 py-2">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="name" value="{{ old('name') }}"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Nama lengkap Anda" required autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="email@contoh.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" id="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Min. 8 karakter" required
                                        oninput="checkStrength(this.value)">
                                    <button type="button" class="input-group-text bg-white border-start-0"
                                        onclick="togglePassword('password', 'eyeIcon1')">
                                        <i class="bi bi-eye" id="eyeIcon1"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Password strength bar --}}
                                <div class="mt-2">
                                    <div class="progress" style="height:4px;">
                                        <div class="progress-bar password-strength" id="strengthBar"
                                            role="progressbar" style="width:0%"></div>
                                    </div>
                                    <small id="strengthText" class="text-muted"></small>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-control"
                                        placeholder="Ulangi password" required>
                                    <button type="button" class="input-group-text bg-white border-start-0"
                                        onclick="togglePassword('password_confirmation', 'eyeIcon2')">
                                        <i class="bi bi-eye" id="eyeIcon2"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-register text-white w-100 mb-3">
                                <i class="bi bi-person-check me-2"></i>Daftar Sekarang
                            </button>
                            <div class="text-center">
                                <span class="text-muted small">Sudah punya akun?</span>
                                <a href="{{ route('login') }}" class="small ms-1 fw-semibold text-success">
                                    Masuk di sini
                                </a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    function checkStrength(value) {
        const bar  = document.getElementById('strengthBar');
        const text = document.getElementById('strengthText');
        let strength = 0;

        if (value.length >= 8)               strength++;
        if (/[A-Z]/.test(value))             strength++;
        if (/[0-9]/.test(value))             strength++;
        if (/[^A-Za-z0-9]/.test(value))      strength++;

        const levels = [
            { width: '0%',   color: '',          label: '' },
            { width: '25%',  color: 'bg-danger',  label: 'Lemah' },
            { width: '50%',  color: 'bg-warning', label: 'Cukup' },
            { width: '75%',  color: 'bg-info',    label: 'Kuat' },
            { width: '100%', color: 'bg-success', label: 'Sangat Kuat' },
        ];

        bar.style.width = levels[strength].width;
        bar.className   = 'progress-bar password-strength ' + levels[strength].color;
        text.textContent = value.length > 0 ? 'Kekuatan: ' + levels[strength].label : '';
    }
</script>
</body>
</html>