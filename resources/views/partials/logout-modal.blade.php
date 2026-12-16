{{-- Konfirmasi dua langkah sebelum keluar --}}
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content logout-modal">
            <div class="modal-body text-center">
                <span class="logout-icon"><i class="bi bi-box-arrow-right"></i></span>
                <h5 class="mb-2" id="logoutModalLabel">Apakah Anda Yakin Ingin Keluar?</h5>
                <p class="text-muted mb-4" style="font-size:.85rem;line-height:1.7">
                    Sesi Anda akan berakhir dan Anda perlu masuk kembali untuk mengakses ARTEGA.
                </p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-danger" data-logout-confirm>
                        <i class="bi bi-box-arrow-right me-1"></i> Yakin
                    </button>
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Ga Jadi</button>
                </div>
            </div>
        </div>
    </div>
</div>
