<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="stat-card py-3 d-flex align-items-center gap-2">
            <span class="stat-icon bg-soft-blue mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-people"></i></span>
            <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['total'] }}</div><div class="stat-label">Total Akun</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card py-3 d-flex align-items-center gap-2">
            <span class="stat-icon bg-soft-cyan mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-shield-check"></i></span>
            <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['admin'] }}</div><div class="stat-label">Administrator</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card py-3 d-flex align-items-center gap-2">
            <span class="stat-icon bg-soft-green mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-person-check"></i></span>
            <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['user'] }}</div><div class="stat-label">Pengguna</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card py-3 d-flex align-items-center gap-2">
            <span class="stat-icon bg-soft-red mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-person-x"></i></span>
            <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['nonaktif'] }}</div><div class="stat-label">Nonaktif</div></div>
        </div>
    </div>
</div>
