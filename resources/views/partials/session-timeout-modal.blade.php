{{-- Peringatan sesi akan berakhir karena tidak ada aktivitas --}}
<div class="modal fade auth-modal" id="sessionTimeoutModal" tabindex="-1" aria-labelledby="sessionTimeoutLabel"
     aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sessionTimeoutLabel">
                    <i class="bi bi-hourglass-split me-1 text-warning"></i> Sesi Hampir Berakhir
                </h5>
            </div>
            <div class="modal-body text-center">
                <span class="stat-icon bg-soft-amber mb-3" style="width:56px;height:56px;font-size:1.4rem">
                    <i class="bi bi-shield-lock"></i>
                </span>
                <p class="mb-2" style="font-size:.88rem">
                    Tidak ada aktivitas terdeteksi. Sesi Anda akan berakhir otomatis dalam
                </p>
                <div class="fw-bold mb-2" id="sessionCountdown"
                     style="font-size:1.6rem;font-variant-numeric:tabular-nums;color:#b45309">05:00</div>
                <p class="text-muted mb-0" style="font-size:.78rem">
                    Klik <strong>Tetap Masuk</strong> untuk melanjutkan pekerjaan Anda.
                </p>
            </div>
            <div class="modal-footer d-flex gap-2">
                <form method="POST" action="{{ route('logout') }}" class="flex-grow-1">
                    @csrf
                    <button type="submit" class="btn btn-ghost w-100">Keluar</button>
                </form>
                <button type="button" class="btn btn-brand flex-grow-1" id="sessionExtendBtn">
                    <i class="bi bi-arrow-clockwise me-1"></i> Tetap Masuk
                </button>
            </div>
        </div>
    </div>
</div>
