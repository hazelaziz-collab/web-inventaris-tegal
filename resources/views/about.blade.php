@extends(auth()->check() ? 'layouts.app' : 'layouts.public')

@section('title', 'Tentang')
@section('subtitle', 'Mengenal Dinas Pendidikan dan Kebudayaan Kabupaten Tegal')

@section('content')
    {{-- Pembuka --}}
    <div class="about-hero mb-4">
        <span class="about-eyebrow"><i class="bi bi-buildings"></i> Profil Instansi</span>
        <h2 class="about-title">Mengenal Dinas Pendidikan dan Kebudayaan Kabupaten Tegal</h2>
        <p class="about-lead">Membangun pendidikan, melestarikan kebudayaan, dan mewujudkan pelayanan publik yang berkualitas.</p>
    </div>

    {{-- 01 — Sekilas tentang instansi --}}
    <div class="about-section">
        <div class="about-head">
            <span class="about-num">01</span>
            <div>
                <h3 class="about-heading">Sekilas tentang instansi</h3>
                <p class="about-sub">Peran dan kedudukan dinas dalam pemerintahan daerah</p>
            </div>
        </div>
        <div class="about-body">
            <p>Dinas Pendidikan dan Kebudayaan Kabupaten Tegal merupakan salah satu perangkat daerah di lingkungan Pemerintah Kabupaten Tegal yang memiliki tanggung jawab dalam penyelenggaraan urusan pemerintahan di bidang pendidikan dan kebudayaan.</p>
            <p class="mb-0">Instansi ini berperan dalam mendukung peningkatan kualitas pendidikan serta menjaga, mengembangkan, dan melestarikan kekayaan budaya daerah sebagai bagian dari identitas masyarakat Kabupaten Tegal.</p>

            <figure class="about-figure">
                <img src="{{ asset('dikbud.jpg') }}" alt="Kantor Dinas Pendidikan dan Kebudayaan Kabupaten Tegal" loading="lazy">
            </figure>
        </div>
    </div>

    {{-- 02 — Tugas dan fungsi --}}
    <div class="about-section">
        <div class="about-head">
            <span class="about-num">02</span>
            <div>
                <h3 class="about-heading">Tugas dan fungsi</h3>
                <p class="about-sub">Tanggung jawab utama di bidang pendidikan dan kebudayaan</p>
            </div>
        </div>
        <div class="about-body">
            <p>Dinas Pendidikan dan Kebudayaan Kabupaten Tegal mempunyai tugas membantu Bupati dalam melaksanakan urusan pemerintahan bidang pendidikan dan bidang kebudayaan yang menjadi kewenangan daerah.</p>
            <p class="mb-2">Dalam menjalankan tugas tersebut, instansi memiliki fungsi utama:</p>
            <ul class="about-list">
                <li><i class="bi bi-check2-circle"></i><span>Merumuskan kebijakan teknis bidang pendidikan dan kebudayaan.</span></li>
                <li><i class="bi bi-check2-circle"></i><span>Melaksanakan kebijakan serta program di bidang pendidikan dan kebudayaan.</span></li>
                <li><i class="bi bi-check2-circle"></i><span>Melakukan pembinaan dan pengembangan sektor pendidikan dan kebudayaan.</span></li>
                <li><i class="bi bi-check2-circle"></i><span>Melaksanakan evaluasi dan pelaporan kegiatan.</span></li>
                <li><i class="bi bi-check2-circle"></i><span>Menyelenggarakan administrasi dan tata kelola internal dinas.</span></li>
            </ul>
        </div>
    </div>

    {{-- 03 — Bidang pelayanan dan pembinaan --}}
    <div class="about-section">
        <div class="about-head">
            <span class="about-num">03</span>
            <div>
                <h3 class="about-heading">Bidang pelayanan dan pembinaan</h3>
                <p class="about-sub">Layanan yang menjadi fokus penyelenggaraan urusan dinas</p>
            </div>
        </div>
        <div class="about-body">
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="about-service">
                        <span class="about-service-icon bg-soft-blue"><i class="bi bi-mortarboard"></i></span>
                        <div>
                            <div class="about-service-title">Pendidikan Dasar</div>
                            <p class="about-service-desc">Pengembangan dan pembinaan pendidikan SD dan SMP.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="about-service">
                        <span class="about-service-icon bg-soft-green"><i class="bi bi-people"></i></span>
                        <div>
                            <div class="about-service-title">PAUD dan Dikmas</div>
                            <p class="about-service-desc">Pendidikan anak usia dini dan pendidikan masyarakat.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="about-service">
                        <span class="about-service-icon bg-soft-purple"><i class="bi bi-person-workspace"></i></span>
                        <div>
                            <div class="about-service-title">Tenaga Pendidik</div>
                            <p class="about-service-desc">Pembinaan pendidik dan tenaga kependidikan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="about-service">
                        <span class="about-service-icon bg-soft-amber"><i class="bi bi-bank"></i></span>
                        <div>
                            <div class="about-service-title">Kebudayaan</div>
                            <p class="about-service-desc">Pelestarian sejarah, tradisi, kesenian, dan cagar budaya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 04 — Komitmen pelayanan --}}
    <div class="about-section">
        <div class="about-head">
            <span class="about-num">04</span>
            <div>
                <h3 class="about-heading">Komitmen pelayanan</h3>
                <p class="about-sub">Arah dan tujuan penyelenggaraan layanan</p>
            </div>
        </div>
        <div class="about-body">
            <p class="mb-0">Melalui pelaksanaan tugas dan fungsinya, Dinas Pendidikan dan Kebudayaan Kabupaten Tegal berupaya mendukung peningkatan mutu pendidikan, pengembangan potensi masyarakat, serta pelestarian nilai-nilai budaya daerah demi kemajuan Kabupaten Tegal.</p>
        </div>
    </div>

    {{-- 05 — Hubungan dengan ARTEGA --}}
    <div class="about-section">
        <div class="about-head">
            <span class="about-num">05</span>
            <div>
                <h3 class="about-heading">Hubungan dengan ARTEGA</h3>
                <p class="about-sub">Peran sistem informasi inventaris bagi instansi</p>
            </div>
        </div>
        <div class="about-body">
            <p><strong>ARTEGA</strong> (Asset Resource &amp; Technology of Dikbud Kab Tegal) merupakan sistem informasi manajemen inventaris berbasis web yang dikembangkan untuk mendukung pengelolaan data inventaris dan aset pada lingkungan Dinas Pendidikan dan Kebudayaan Kabupaten Tegal.</p>
            <p class="mb-0">Sistem ini dirancang untuk membantu proses pencatatan, pemantauan, pengelolaan data barang, serta identifikasi inventaris melalui QR Code sehingga pengelolaan inventaris dapat dilakukan secara lebih terstruktur, efektif, dan mudah diakses.</p>
        </div>
    </div>

    {{-- Penutup --}}
    <div class="about-closing">
        <span class="about-closing-badge"><i class="bi bi-patch-check-fill"></i> Profil Instansi</span>
        <h3 class="about-closing-title">DINAS PENDIDIKAN DAN KEBUDAYAAN<br>KABUPATEN TEGAL</h3>
        <p class="about-closing-desc">Mendukung kemajuan pendidikan dan pelestarian kebudayaan daerah.</p>
        <p class="about-source mb-0">
            <i class="bi bi-info-circle"></i>
            Sumber informasi: Website resmi Dinas Pendidikan dan Kebudayaan Kabupaten Tegal.
        </p>
    </div>
@endsection
