@extends('layouts.app')

@section('title', 'Scan QR Barang')
@section('subtitle', 'Verifikasi cepat data barang melalui kamera atau kode manual')

@section('content')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-soft">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-camera-video me-1 text-primary"></i> Kamera Pemindai</div>
                    <span class="badge-soft primary"><i class="bi bi-shield-lock"></i> Khusus Admin</span>
                </div>
                <div class="card-body">
                    <div id="qr-reader" class="d-none"></div>
                    <div id="scanPlaceholder" class="scan-placeholder">
                        <div class="text-center">
                            <i class="bi bi-qr-code-scan"></i>
                            <div class="fw-bold" style="font-size:.9rem;color:#475569">Kamera belum aktif</div>
                            <div style="font-size:.76rem">Klik tombol di bawah untuk mulai memindai QR barang.</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="button" id="btnStartScan" class="btn btn-brand">
                            <i class="bi bi-camera-video me-1"></i> Mulai Kamera
                        </button>
                        <button type="button" id="btnStopScan" class="btn btn-ghost d-none">
                            <i class="bi bi-stop-circle me-1"></i> Hentikan
                        </button>
                        <span class="ms-auto align-self-center text-muted" style="font-size:.72rem">
                            <i class="bi bi-info-circle me-1"></i> Kamera membutuhkan akses HTTPS atau localhost.
                        </span>
                    </div>

                    <div id="scanStatus" class="mt-3 d-none"></div>

                    <div class="divider my-4"></div>

                    <form method="POST" action="{{ route('admin.pindai.resolve') }}" id="manualForm">
                        @csrf
                        <label class="form-label">Atau masukkan kode / tempel URL hasil scan</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                            <input type="text" name="kode" id="kodeInput" value="{{ old('kode') }}" class="form-control"
                                   placeholder="Contoh: PC-0001 atau http://localhost:8000/p/xxxx" required>
                            <button type="submit" class="btn btn-brand">
                                <i class="bi bi-arrow-right me-1"></i> Cek
                            </button>
                        </div>
                        <div class="form-text">Hasil pindaian akan langsung diarahkan ke halaman detail barang.</div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft mb-3">
                <div class="card-header"><div class="card-title"><i class="bi bi-lightbulb me-1 text-warning"></i> Cara Menggunakan</div></div>
                <div class="card-body">
                    <div class="d-flex gap-3 mb-3">
                        <span class="stat-icon bg-soft-blue mb-0" style="width:36px;height:36px;font-size:.85rem;flex:0 0 36px">1</span>
                        <div style="font-size:.8rem"><strong>Izinkan akses kamera</strong><div class="text-muted">Browser akan meminta izin saat kamera dinyalakan.</div></div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <span class="stat-icon bg-soft-green mb-0" style="width:36px;height:36px;font-size:.85rem;flex:0 0 36px">2</span>
                        <div style="font-size:.8rem"><strong>Arahkan ke label QR</strong><div class="text-muted">Pastikan QR berada di dalam kotak pemindai.</div></div>
                    </div>
                    <div class="d-flex gap-3">
                        <span class="stat-icon bg-soft-purple mb-0" style="width:36px;height:36px;font-size:.85rem;flex:0 0 36px">3</span>
                        <div style="font-size:.8rem"><strong>Data barang terbuka</strong><div class="text-muted">Sistem otomatis membuka detail barang yang sesuai.</div></div>
                    </div>
                </div>
            </div>

            <div class="card-soft mb-3">
                <div class="card-header"><div class="card-title"><i class="bi bi-bar-chart me-1 text-primary"></i> Status Label</div></div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2" style="font-size:.8rem">
                        <span class="text-muted">Total barang</span>
                        <strong>{{ number_format($ringkasan['total'], 0, ',', '.') }} unit</strong>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2" style="font-size:.8rem">
                        <span class="text-muted">QR aktif</span>
                        <strong>{{ number_format($ringkasan['terverifikasi'], 0, ',', '.') }} unit</strong>
                    </div>
                    <div class="progress progress-thin mt-3">
                        <div class="progress-bar" style="width: {{ $ringkasan['total'] > 0 ? round(($ringkasan['terverifikasi'] / $ringkasan['total']) * 100) : 0 }}%; background:linear-gradient(90deg,#14b8a6,#0ea5e9)"></div>
                    </div>
                    <div class="text-muted mt-2" style="font-size:.7rem">Setiap barang memiliki satu QR unik yang tercetak pada label.</div>

                    <a href="{{ route('admin.barang.label') }}" class="btn btn-soft btn-sm w-100 mt-3">
                        <i class="bi bi-printer me-1"></i> Cetak Label QR
                    </a>
                </div>
            </div>

            <div class="flash-alert info mb-0">
                <i class="bi bi-info-circle"></i>
                <div style="font-size:.78rem">
                    Halaman data barang hasil scan dapat dibuka siapa saja (publik) untuk keperluan verifikasi.
                    Namun fitur <strong>pemindai kamera</strong> ini hanya tersedia untuk administrator.
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    (function () {
        const startBtn = document.getElementById('btnStartScan');
        const stopBtn = document.getElementById('btnStopScan');
        const reader = document.getElementById('qr-reader');
        const placeholder = document.getElementById('scanPlaceholder');
        const status = document.getElementById('scanStatus');
        const manualForm = document.getElementById('manualForm');
        const kodeInput = document.getElementById('kodeInput');

        let scanner = null;
        let scanning = false;

        function showStatus(type, message) {
            if (!status) return;
            status.className = 'mt-3';
            status.innerHTML = '<div class="flash-alert ' + type + ' mb-0"><i class="bi ' +
                (type === 'danger' ? 'bi-exclamation-octagon' : type === 'success' ? 'bi-check2-circle' : 'bi-info-circle') +
                '"></i><div>' + message + '</div></div>';
        }

        async function startScanner() {
            if (typeof Html5Qrcode === 'undefined') {
                showStatus('danger', 'Pustaka pemindai gagal dimuat. Periksa koneksi internet Anda.');
                return;
            }

            try {
                scanner = new Html5Qrcode('qr-reader');
                reader.classList.remove('d-none');
                placeholder.classList.add('d-none');

                await scanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 240, height: 240 }, aspectRatio: 1.0 },
                    (decodedText) => {
                        if (!scanning) return;
                        scanning = false;

                        if (navigator.vibrate) navigator.vibrate(120);
                        showStatus('success', 'QR terbaca: <strong>' + decodedText + '</strong>. Membuka data barang...');

                        kodeInput.value = decodedText;
                        stopScanner().finally(() => manualForm.submit());
                    },
                    () => { /* abaikan error frame */ }
                );

                scanning = true;
                startBtn.classList.add('d-none');
                stopBtn.classList.remove('d-none');
                showStatus('info', 'Kamera aktif. Arahkan ke label QR barang.');
            } catch (err) {
                scanning = false;
                reader.classList.add('d-none');
                placeholder.classList.remove('d-none');
                showStatus('danger', 'Tidak dapat mengakses kamera: ' + (err && err.message ? err.message : err) +
                    '. Pastikan izin kamera diberikan dan situs diakses melalui localhost / HTTPS.');
            }
        }

        async function stopScanner() {
            if (scanner) {
                try { await scanner.stop(); } catch (e) { /* kamera sudah berhenti */ }
                try { await scanner.clear(); } catch (e) { /* abaikan */ }
                scanner = null;
            }
            scanning = false;
            reader.classList.add('d-none');
            placeholder.classList.remove('d-none');
            startBtn.classList.remove('d-none');
            stopBtn.classList.add('d-none');
        }

        startBtn?.addEventListener('click', startScanner);
        stopBtn?.addEventListener('click', stopScanner);
    })();
</script>
@endpush
