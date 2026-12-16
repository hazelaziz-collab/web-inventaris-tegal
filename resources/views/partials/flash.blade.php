@if (session('success'))
    <div class="flash-alert success mb-3" data-autohide>
        <i class="bi bi-check2-circle"></i>
        <div class="flex-grow-1">{{ session('success') }}</div>
        <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="alert" aria-label="Tutup" style="font-size:.75rem"></button>
    </div>
@endif

@if (session('error'))
    <div class="flash-alert danger mb-3" data-autohide>
        <i class="bi bi-exclamation-octagon"></i>
        <div class="flex-grow-1">{{ session('error') }}</div>
        <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="alert" aria-label="Tutup" style="font-size:.75rem"></button>
    </div>
@endif

@if (session('info'))
    <div class="flash-alert info mb-3" data-autohide>
        <i class="bi bi-info-circle"></i>
        <div class="flex-grow-1">{{ session('info') }}</div>
        <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="alert" aria-label="Tutup" style="font-size:.75rem"></button>
    </div>
@endif

@if ($errors->any())
    <div class="flash-alert danger mb-3">
        <i class="bi bi-exclamation-triangle"></i>
        <div class="flex-grow-1">
            <strong class="d-block mb-1" style="font-size:.82rem">Periksa kembali isian Anda:</strong>
            <ul class="mb-0 ps-3" style="font-size:.8rem">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="alert" aria-label="Tutup" style="font-size:.75rem"></button>
    </div>
@endif
