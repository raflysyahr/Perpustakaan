@php
    use Illuminate\Support\MessageBag;

    $errors = $errors ?? new MessageBag();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup — Konfigurasi Database</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,.08), 0 8px 24px rgba(0,0,0,.06);
            width: 100%;
            max-width: 460px;
            overflow: hidden;
        }
        .card-header {
            padding: 28px 32px 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .step-badge {
            font-size: 11px;
            color: #999;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .card-header h1 { font-size: 18px; font-weight: 600; color: #111; }
        .card-header p  { font-size: 13px; color: #888; margin-top: 4px; }
        .card-body { padding: 24px 32px 28px; }
        .steps {
            display: flex;
            gap: 6px;
            margin-bottom: 24px;
        }
        .steps span {
            height: 3px;
            flex: 1;
            border-radius: 2px;
            background: #e8e8e8;
        }
        .steps span.active  { background: #111; }
        .steps span.done    { background: #4caf50; }
        .form-group { margin-bottom: 16px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            margin-bottom: 6px;
        }
        .hint { font-weight: 400; color: #aaa; margin-left: 4px; }
        .row { display: grid; grid-template-columns: 1fr 100px; gap: 10px; }
        input {
            width: 100%;
            padding: 9px 12px;
            font-size: 14px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            outline: none;
            transition: border-color .15s;
            font-family: inherit;
        }
        input:focus { border-color: #111; }
        .alert {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .alert-error   { background: #fff0f0; color: #c0392b; border: 1px solid #fcc; }
        .alert-success { background: #f0fff4; color: #27ae60; border: 1px solid #b2dfdb; }
        #test-result { display: none; margin-bottom: 16px; }
        .btn-row { display: flex; gap: 8px; margin-top: 20px; }
        button {
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 500;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-family: inherit;
            transition: opacity .15s;
        }
        .btn-primary { background: #111; color: #fff; flex: 1; }
        .btn-primary:hover { opacity: .8; }
        .btn-outline {
            background: transparent;
            border: 1.5px solid #e0e0e0;
            color: #555;
        }
        .btn-outline:hover { border-color: #999; }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <div class="step-badge">Step 1 dari 3</div>
        <h1>Konfigurasi Database</h1>
        <p>Masukkan detail koneksi database MySQL.</p>
    </div>
    <div class="card-body">
        <div class="steps">
            <span class="active"></span>
            <span></span>
            <span></span>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $err) <div>{{ $err }}</div> @endforeach
            </div>
        @endif

        <div id="test-result" class="alert"></div>

        <form method="POST" action="{{ route('setup.save') }}" id="db-form">
            @csrf

            <div class="form-group row">
                <div>
                    <label>Host</label>
                    <input type="text" name="db_host" value="{{ old('db_host', '127.0.0.1') }}" required>
                </div>
                <div>
                    <label>Port</label>
                    <input type="text" name="db_port" value="{{ old('db_port', '3306') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Nama Database</label>
                <input type="text" name="db_database" value="{{ old('db_database') }}" placeholder="nama_database" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="db_username" value="{{ old('db_username', 'root') }}" required>
            </div>

            <div class="form-group">
                <label>Password <span class="hint">(kosongkan jika tidak ada)</span></label>
                <input type="password" name="db_password" placeholder="••••••••">
            </div>

            <div class="btn-row">
                <button type="submit" id="submit-btn" class="btn-primary">Simpan & Lanjut →</button>
                <button type="button" class="btn-outline" onclick="testConn()">Test</button>
            </div>
        </form>
    </div>
</div>

<script>
const form = document.getElementById('db-form');
const btn = document.getElementById('submit-btn');
const testResult = document.getElementById('test-result');

form.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    btn.disabled = true;
    btn.textContent = 'Memproses...';
    testResult.style.display = 'none';

    const formData = new FormData(form);
    formData.append('_token', '{{ csrf_token() }}');

    try {
        const res = await fetch('{{ route("setup.save") }}', {
            method: 'POST',
            body: formData
        });

        if (res.ok) {
            const data = await res.json();
            if (data.success || data.redirect) {
                window.location.href = data.redirect || '{{ route("setup.admin") }}';
            }
        } else {
            const errorData = await res.json();
            showError(errorData.message || errorData.errors?.db_host?.[0] || 'Terjadi kesalahan');
            btn.disabled = false;
            btn.textContent = 'Simpan & Lanjut →';
        }
    } catch (err) {
        // Connection error - server restart
        btn.textContent = 'Menunggu server...';
        
        await new Promise(r => setTimeout(r, 3000));
        
        try {
            const checkRes = await fetch('{{ route("setup.admin") }}');
            if (checkRes.ok) {
                window.location.href = '{{ route("setup.admin") }}';
            }
        } catch {
            showError('Tidak dapat terhubung ke server. Silakan coba lagi.');
            btn.disabled = false;
            btn.textContent = 'Simpan & Lanjut →';
        }
    }
});

async function testConn() {
    const btn = event.target;
    testResult.textContent = '...';
    testResult.style.display = 'block';
    testResult.className = 'alert';
    btn.disabled = true;

    const data = new FormData(form);
    data.append('_token', '{{ csrf_token() }}');

    try {
        const res = await fetch('{{ route("setup.test-db") }}', { method: 'POST', body: data });
        const json = await res.json();
        testResult.className = 'alert ' + (json.success ? 'alert-success' : 'alert-error');
        testResult.textContent = (json.success ? '✓ ' : '✗ ') + json.message;
    } catch (e) {
        testResult.className = 'alert alert-error';
        testResult.textContent = 'Gagal menghubungi server.';
    }

    btn.disabled = false;
}

function showError(msg) {
    testResult.style.display = 'block';
    testResult.className = 'alert alert-error';
    testResult.textContent = msg;
}
</script>
</body>
</html>
