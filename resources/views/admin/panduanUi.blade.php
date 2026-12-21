@extends('layouts.mainLayout')

@section('title', 'Panduan UI | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
        <h1 class="page-title">Panduan UI</h1>
        <p class="page-subtitle">Acuan komponen visual untuk menjaga tampilan halaman tetap konsisten.</p>
    </div>
</div>
@endsection

@section('content')
<div class="col-12 ui-reference-page">
    <style>
        .ui-reference-page .badge-table.info {
                            background-color: var(--brand-lime);
                            color: #FFFFFF;
        }

        .ui-reference-page .btn-custom-secondary {
            background-color: #77738F;
            border-color: #77738F;
            color: #FFFFFF;
        }

        .ui-reference-page .btn-custom-secondary:hover {
            background-color: #66627D;
            border-color: #66627D;
            color: #FFFFFF;
        }

        .ui-reference-page .btn-custom-outline-secondary {
            border-color: #77738F;
            color: #6C6883;
        }

        .ui-reference-page .btn-custom-outline-secondary:hover {
            background-color: #77738F;
            border-color: #77738F;
            color: #FFFFFF;
        }

        .ui-reference-page .ui-btn-semantic {
            background-color: var(--ui-btn-bg);
            border-color: var(--ui-btn-bg);
            color: var(--ui-btn-color);
        }

        .ui-reference-page .ui-btn-semantic:hover {
            background-color: var(--ui-btn-hover);
            border-color: var(--ui-btn-hover);
            color: var(--ui-btn-color);
        }

        .ui-reference-page .ui-btn-outline {
            background-color: transparent;
            border-color: var(--ui-btn-outline-color);
            color: var(--ui-btn-outline-color);
        }

        .ui-reference-page .ui-btn-outline:hover {
            background-color: var(--ui-btn-bg);
            border-color: var(--ui-btn-bg);
            color: var(--ui-btn-color);
        }

        .ui-reference-page .ui-btn-success {
            --ui-btn-bg: #159B62;
            --ui-btn-hover: #0E854F;
            --ui-btn-color: #FFFFFF;
            --ui-btn-outline-color: #159B62;
        }

        .ui-reference-page .ui-btn-danger {
            --ui-btn-bg: #DE3D55;
            --ui-btn-hover: #C92C44;
            --ui-btn-color: #FFFFFF;
            --ui-btn-outline-color: #DE3D55;
        }

        .ui-reference-page .ui-btn-warning {
            --ui-btn-bg: #E5A33B;
            --ui-btn-hover: #CC8C2D;
            --ui-btn-color: #ffffff;
            --ui-btn-outline-color: #A66E17;
        }

        .ui-reference-page .ui-btn-info {
            --ui-btn-bg: #168ACB;
            --ui-btn-hover: #0D75B3;
            --ui-btn-color: #FFFFFF;
            --ui-btn-outline-color: #168ACB;
        }

        .ui-reference-page .ui-btn-light {
            --ui-btn-bg: #F3F4FA;
            --ui-btn-hover: #E8EAF4;
            --ui-btn-color: #1F2937;
            --ui-btn-outline-color: #64748B;
        }

        .ui-reference-page .ui-btn-dark {
            --ui-btn-bg: #17122F;
            --ui-btn-hover: #100C23;
            --ui-btn-color: #FFFFFF;
            --ui-btn-outline-color: #17122F;
        }

        .ui-reference-page .ui-btn-link {
            border-color: transparent;
            background-color: transparent;
            color: #7044D2;
        }

        .ui-reference-page .ui-btn-link:hover {
            background-color: rgba(112, 68, 210, 0.08);
            border-color: transparent;
            color: #5634AE;
        }

        .ui-reference-page .ui-icon-button {
            width: 46px;
            height: 46px;
            padding: 0;
            font-size: 1.1rem;
        }

        .ui-reference-page .ui-icon-button-circle {
            border-radius: 50%;
        }

        .ui-reference-page .ui-button-caption {
            color: var(--text-muted-green);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .ui-reference-page .ui-button-section-title {
            font-size: 1.25rem;
            margin: 0 0 1rem;
        }

        .ui-reference-page .ui-card-description {
            color: var(--text-muted-green);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .ui-reference-page .alert-custom-info {
                            background-color: #EAF2FF;
                            border-color: #C9D9F3;
                            color: #234675;
        }

        .ui-reference-page .ui-breadcrumb .breadcrumb-item,
        .ui-reference-page .ui-breadcrumb .breadcrumb-item a {
                            color: #64748B;
        }

        .ui-reference-page .ui-breadcrumb .breadcrumb-item.active {
                            color: #123B6D;
                            font-weight: 700;
        }

        .ui-reference-page .ui-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
                            color: #94A3B8;
        }

        .ui-reference-page .accordion {
                            --bs-accordion-border-color: #E2E8F0;
                            --bs-accordion-btn-focus-box-shadow: 0 0 0 3px rgba(18, 59, 109, 0.14);
                            --bs-accordion-active-bg: rgba(18, 59, 109, 0.08);
                            --bs-accordion-active-color: #123B6D;
                            --bs-accordion-btn-icon-width: 1rem;
                            border-radius: 10px;
                            overflow: hidden;
        }

        .ui-reference-page .accordion-button {
                            font-weight: 600;
        }

        .ui-reference-page .accordion-button:not(.collapsed) {
                            box-shadow: inset 0 -1px 0 #E2E8F0;
        }

        .ui-reference-page .accordion-body {
                            color: #64748B;
        }

        .ui-reference-page .ui-pagination-wrap {
                            border: 1px solid #E2E8F0;
                            border-radius: 12px;
                            padding: 1.25rem;
                            background: #FFFFFF;
        }

        .ui-reference-page .ui-pagination {
                            gap: 6px;
                            margin: 0;
        }

        .ui-reference-page .ui-pagination .page-link {
                            min-width: 42px;
                            height: 42px;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            border: 1px solid #D6E0EE;
                            border-radius: 10px !important;
                            color: #1F2937;
                            background-color: #FFFFFF;
                            font-weight: 600;
        }

        .ui-reference-page .ui-pagination .page-link:hover {
                            background-color: #EAF2FF;
                            border-color: #B8CCEA;
                            color: #123B6D;
        }

        .ui-reference-page .ui-pagination .page-item.active .page-link {
                            background-color: var(--brand-lime);
                            border-color: var(--brand-lime);
                            color: #FFFFFF;
                            box-shadow: 0 4px 10px rgba(47, 107, 255, 0.2);
        }

        .ui-reference-page .ui-pagination .page-item.disabled .page-link {
                            background-color: #FFFFFF;
                            border-color: #E8EDF4;
                            color: #C4CDD8;
        }

        .tooltip.ui-reference-tooltip .tooltip-inner {
                            background-color: #0B1F3A;
                            border-radius: 8px;
                            padding: 0.45rem 0.7rem;
        }

        .tooltip.ui-reference-tooltip.bs-tooltip-top .tooltip-arrow::before {
                            border-top-color: #0B1F3A;
        }
    </style>
    <div class="row g-4">
        <div class="col-12">
                            <div class="alert-custom alert-custom-primary" role="note">
                                <i class="bi bi-info-circle-fill alert-custom-icon" aria-hidden="true"></i>
                                <div class="alert-custom-content">
                                    Gunakan kelas komponen yang sudah tersedia di tema ini. Contoh pada halaman ini hanya untuk referensi
                                    dan tidak menyimpan atau mengubah data.
                                </div>
            </div>
        </div>

        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div>
                                        <h2 class="card-title">Breadcrumbs</h2>
                                        <p class="page-subtitle mt-1">Tampilkan posisi halaman saat berada di dalam beberapa tingkat navigasi.</p>
                                    </div>
                                </div>
                                <nav aria-label="Breadcrumb">
                                    <ol class="breadcrumb ui-breadcrumb mb-0">
                                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="#">Pengelolaan</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Panduan UI</li>
                                    </ol>
                                </nav>
                                <hr>
                                <p class="mb-0"><code>nav aria-label="Breadcrumb"</code> | <code>ol.breadcrumb</code></p>
            </div>
        </div>

        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div>
                                        <h2 class="card-title">Warna & tipografi</h2>
                                        <p class="page-subtitle mt-1">Palet dan hierarki dasar yang digunakan pada dashboard.</p>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-6 col-md-4 col-xl-2">
                                        <div class="p-3 rounded-3 text-white" style="background: var(--brand-forest-dark);">Brand dark</div>
                                        <code>--brand-forest-dark</code>
                                    </div>
                                    <div class="col-6 col-md-4 col-xl-2">
                                        <div class="p-3 rounded-3 text-white" style="background: var(--brand-forest-medium);">Brand medium</div>
                                        <code>--brand-forest-medium</code>
                                    </div>
                                    <div class="col-6 col-md-4 col-xl-2">
                                        <div class="p-3 rounded-3" style="background: var(--brand-lime); color: var(--brand-forest-dark);">Aksen</div>
                                        <code>--brand-lime</code>
                                    </div>
                                    <div class="col-6 col-md-4 col-xl-2">
                                        <div class="p-3 rounded-3" style="background: var(--sys-green-bg); color: var(--sys-green);">Sukses</div>
                                        <code>--sys-green</code>
                                    </div>
                                    <div class="col-6 col-md-4 col-xl-2">
                                        <div class="p-3 rounded-3" style="background: var(--sys-orange-bg); color: var(--sys-orange);">Peringatan</div>
                                        <code>--sys-orange</code>
                                    </div>
                                    <div class="col-6 col-md-4 col-xl-2">
                                        <div class="p-3 rounded-3" style="background: var(--sys-red-bg); color: var(--sys-red);">Bahaya</div>
                                        <code>--sys-red</code>
                                    </div>
                                </div>
                                <hr>
                                <h3 class="h5 mb-2">Judul bagian</h3>
                                <p class="text-secondary mb-0">Gunakan judul yang ringkas, teks pendukung untuk konteks, dan warna muted untuk keterangan sekunder.</p>
                            </div>
        </div>

        <div class="col-12">
            <h2 class="ui-button-section-title">Buttons</h2>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Solid Buttons</h3>
                    <span class="ui-card-description">Default button styles</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn-custom btn-custom-primary">Primary</button>
                    <button type="button" class="btn-custom btn-custom-secondary">Secondary</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-success">Success</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-danger">Danger</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-warning">Warning</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-info">Info</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-light">Light</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-dark">Dark</button>
                    <button type="button" class="btn-custom ui-btn-link">Link</button>
                </div>
                <hr>
                <p class="mb-0"><code>btn-custom</code> + kelas warna sesuai peran tombol.</p>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Outline Buttons</h3>
                    <span class="ui-card-description">Outlined button styles</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn-custom btn-custom-outline-primary">Primary</button>
                    <button type="button" class="btn-custom btn-custom-outline-secondary">Secondary</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-success ui-btn-outline">Success</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-danger ui-btn-outline">Danger</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-warning ui-btn-outline">Warning</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-info ui-btn-outline">Info</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-light ui-btn-outline">Light</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-dark ui-btn-outline">Dark</button>
                </div>
                <hr>
                <p class="mb-0"><code>btn-custom</code> + <code>ui-btn-outline</code> untuk gaya garis.</p>
            </div>
        </div>

        <div class="col-12">
            <h2 class="ui-button-section-title">Button Sizes</h2>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Size Variations</h3>
                    <span class="ui-card-description">Small, default, and large buttons</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <button type="button" class="btn-custom btn-custom-primary btn-custom-sm">Small</button>
                    <button type="button" class="btn-custom btn-custom-primary">Default</button>
                    <button type="button" class="btn-custom btn-custom-primary btn-custom-lg">Large</button>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" class="btn-custom btn-custom-outline-secondary btn-custom-sm">Small</button>
                    <button type="button" class="btn-custom btn-custom-outline-secondary">Default</button>
                    <button type="button" class="btn-custom btn-custom-outline-secondary btn-custom-lg">Large</button>
                </div>
                <hr>
                <p class="mb-0"><code>btn-custom-sm</code> | <code>btn-custom-lg</code></p>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Block Buttons</h3>
                    <span class="ui-card-description">Full-width button options</span>
                </div>
                <button type="button" class="btn-custom btn-custom-primary w-100 mb-2">Block Button</button>
                <button type="button" class="btn-custom btn-custom-outline-secondary w-100">Block Button</button>
                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn-custom btn-custom-secondary">Cancel</button>
                    <button type="button" class="btn-custom btn-custom-primary">Save Changes</button>
                </div>
            </div>
        </div>

        <div class="col-12">
            <h2 class="ui-button-section-title">Buttons with Icons</h2>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Icon Buttons</h3>
                    <span class="ui-card-description">Buttons with icons</span>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="btn-custom btn-custom-primary"><i class="bi bi-download"></i>Download</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-success"><i class="bi bi-check-lg"></i>Approve</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-danger"><i class="bi bi-trash"></i>Delete</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-info"><i class="bi bi-upload"></i>Upload</button>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn-custom btn-custom-outline-primary"><i class="bi bi-pencil"></i>Edit</button>
                    <button type="button" class="btn-custom btn-custom-outline-secondary"><i class="bi bi-share"></i>Share</button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-success ui-btn-outline">Next <i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Icon Only Buttons</h3>
                    <span class="ui-card-description">Square and circle icon buttons</span>
                </div>
                <p class="ui-button-caption mb-2">Square Icons</p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <button type="button" class="btn-custom btn-custom-primary ui-icon-button" aria-label="Tambah" title="Tambah"><i class="bi bi-plus-lg"></i></button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-success ui-icon-button" aria-label="Setujui" title="Setujui"><i class="bi bi-check-lg"></i></button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-danger ui-icon-button" aria-label="Tutup" title="Tutup"><i class="bi bi-x-lg"></i></button>
                    <button type="button" class="btn-custom btn-custom-outline-secondary ui-icon-button" aria-label="Pengaturan" title="Pengaturan"><i class="bi bi-gear"></i></button>
                    <button type="button" class="btn-custom btn-custom-outline-primary ui-icon-button" aria-label="Cari" title="Cari"><i class="bi bi-search"></i></button>
                </div>
                <p class="ui-button-caption mb-2">Circle Icons</p>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn-custom btn-custom-primary ui-icon-button ui-icon-button-circle" aria-label="Tambah" title="Tambah"><i class="bi bi-plus-lg"></i></button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-success ui-icon-button ui-icon-button-circle" aria-label="Setujui" title="Setujui"><i class="bi bi-check-lg"></i></button>
                    <button type="button" class="btn-custom ui-btn-semantic ui-btn-danger ui-icon-button ui-icon-button-circle" aria-label="Tutup" title="Tutup"><i class="bi bi-x-lg"></i></button>
                    <button type="button" class="btn-custom btn-custom-outline-secondary ui-icon-button ui-icon-button-circle" aria-label="Pengaturan" title="Pengaturan"><i class="bi bi-gear"></i></button>
                    <button type="button" class="btn-custom btn-custom-outline-primary ui-icon-button ui-icon-button-circle" aria-label="Cari" title="Cari"><i class="bi bi-search"></i></button>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h2 class="card-title">Alert & status</h2>
                                </div>
                                <div class="alert-custom alert-custom-success" role="alert">
                                    <i class="bi bi-check-circle-fill alert-custom-icon" aria-hidden="true"></i>
                                    <div class="alert-custom-content">Data berhasil disimpan.</div>
                                </div>
                                <div class="alert-custom alert-custom-warning" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill alert-custom-icon" aria-hidden="true"></i>
                                    <div class="alert-custom-content">Periksa kembali data sebelum melanjutkan.</div>
                                </div>
                                <div class="alert-custom alert-custom-danger" role="alert">
                                    <i class="bi bi-x-circle-fill alert-custom-icon" aria-hidden="true"></i>
                                    <div class="alert-custom-content">Terjadi kesalahan. Silakan coba kembali.</div>
                                </div>
                                <div class="alert-custom alert-custom-info" role="alert">
                                    <i class="bi bi-info-circle-fill alert-custom-icon" aria-hidden="true"></i>
                                    <div class="alert-custom-content">Informasi untuk membantu pengguna memahami konteks.</div>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge-table primary">Menunggu</span>
                                    <span class="badge-table success">Aktif</span>
                                    <span class="badge-table warning">Perlu ditinjau</span>
                                    <span class="badge-table danger">Ditolak</span>
                                    <span class="badge-table info">Informasi</span>
                                </div>
                                <hr>
                                <p class="mb-0"><code>alert-custom alert-custom-success</code> | <code>badge-table success</code></p>
            </div>
        </div>

        <div class="col-12 col-xl-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <div>
                                        <h2 class="card-title">Form</h2>
                                        <p class="page-subtitle mt-1">Label selalu dipasangkan dengan input yang memiliki ID.</p>
                    </div>
                </div>
                                <form aria-label="Contoh tampilan form">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <label for="contohNama" class="form-label">Nama lengkap <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-custom" id="contohNama" placeholder="Masukkan nama">
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label for="contohStatus" class="form-label">Status</label>
                                            <select class="form-select form-select-custom" id="contohStatus">
                                                <option selected>Pilih status</option>
                                                <option value="aktif">Aktif</option>
                                                <option value="nonaktif">Nonaktif</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label for="contohCatatan" class="form-label">Catatan</label>
                                            <textarea class="form-control form-control-custom" id="contohCatatan" rows="3" placeholder="Tulis keterangan tambahan"></textarea>
                                            <div class="form-text">Gunakan teks bantu untuk menjelaskan format atau aturan input.</div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check-custom">
                                                <input class="form-check-input-custom" type="checkbox" value="" id="contohPersetujuan">
                                                <label for="contohPersetujuan">Saya menyetujui data yang dimasukkan.</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                        <button type="button" class="btn-custom btn-custom-light">Batal</button>
                                        <button type="button" class="btn-custom btn-custom-primary">Simpan</button>
                                    </div>
                                </form>
                                <hr>
                                <p class="mb-0"><code>form-control form-control-custom</code> | <code>form-select form-select-custom</code></p>
            </div>
        </div>

        <div class="col-12 col-xl-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <div>
                                        <h2 class="card-title">Grid & kolom</h2>
                                        <p class="page-subtitle mt-1">Gunakan Bootstrap grid agar layout responsif.</p>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-12"><div class="p-3 rounded-3 bg-light border">Lebar penuh | <code>col-12</code></div></div>
                                    <div class="col-12 col-md-6"><div class="p-3 rounded-3 bg-light border">Setengah | <code>col-12 col-md-6</code></div></div>
                                    <div class="col-12 col-md-6"><div class="p-3 rounded-3 bg-light border">Setengah | <code>col-12 col-md-6</code></div></div>
                                    <div class="col-12 col-md-4"><div class="p-3 rounded-3 bg-light border">Sepertiga | <code>col-md-4</code></div></div>
                                    <div class="col-12 col-md-4"><div class="p-3 rounded-3 bg-light border">Sepertiga | <code>col-md-4</code></div></div>
                                    <div class="col-12 col-md-4"><div class="p-3 rounded-3 bg-light border">Sepertiga | <code>col-md-4</code></div></div>
                                </div>
                                <hr>
                                <p class="text-secondary small mb-0">Pola halaman: letakkan setiap blok dalam <code>.row g-4</code>, lalu atur lebar dengan <code>col-12</code>, <code>col-md-6</code>, atau <code>col-lg-4</code>.</p>
                            </div>
        </div>

        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div>
                                        <h2 class="card-title">Default Accordion</h2>
                                        <p class="page-subtitle mt-1">Kelompokkan informasi yang bisa dibuka saat diperlukan.</p>
                                    </div>
                                </div>
                                <div class="accordion" id="panduanAccordion">
                                    <div class="accordion-item">
                                        <h3 class="accordion-header" id="panduanHeadingSatu">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panduanCollapseSatu" aria-expanded="true" aria-controls="panduanCollapseSatu">
                                                Item Accordion #1
                                            </button>
                                        </h3>
                                        <div id="panduanCollapseSatu" class="accordion-collapse collapse show" aria-labelledby="panduanHeadingSatu" data-bs-parent="#panduanAccordion">
                                            <div class="accordion-body">Panel ini terbuka secara default. Gunakan accordion untuk mengelompokkan konten tambahan, seperti FAQ atau detail lanjutan, agar halaman tetap ringkas dan mudah dibaca.</div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h3 class="accordion-header" id="panduanHeadingDua">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panduanCollapseDua" aria-expanded="false" aria-controls="panduanCollapseDua">
                                                Item Accordion #2
                                            </button>
                                        </h3>
                                        <div id="panduanCollapseDua" class="accordion-collapse collapse" aria-labelledby="panduanHeadingDua" data-bs-parent="#panduanAccordion">
                                            <div class="accordion-body">Gunakan judul yang jelas dan ringkas agar isi panel mudah dipahami sebelum pengguna membukanya.</div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h3 class="accordion-header" id="panduanHeadingTiga">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panduanCollapseTiga" aria-expanded="false" aria-controls="panduanCollapseTiga">
                                                Item Accordion #3
                                            </button>
                                        </h3>
                                        <div id="panduanCollapseTiga" class="accordion-collapse collapse" aria-labelledby="panduanHeadingTiga" data-bs-parent="#panduanAccordion">
                                            <div class="accordion-body">Pastikan indikator buka dan tutup tetap terlihat, serta sediakan ruang yang cukup untuk membaca isi panel.</div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <p class="mb-0"><code>accordion</code> | <code>accordion-button</code> | <code>accordion-collapse</code></p>
            </div>
        </div>

        <div class="col-12 col-xl-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <div>
                                        <h2 class="card-title">Pagination</h2>
                                        <p class="page-subtitle mt-1">Pola halaman aktif dan tombol navigasi, mengikuti contoh yang dikirim.</p>
                                    </div>
                                </div>
                                <div class="ui-pagination-wrap">
                                    <nav aria-label="Navigasi halaman contoh">
                                        <ul class="pagination ui-pagination">
                                            <li class="page-item disabled"><span class="page-link" aria-label="Halaman sebelumnya" aria-disabled="true"><i class="bi bi-chevron-left"></i></span></li>
                                            <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                                            <li class="page-item"><a class="page-link" href="#" aria-label="Halaman berikutnya"><i class="bi bi-chevron-right"></i></a></li>
                                        </ul>
                                    </nav>
                                </div>
                                <hr>
                                <p class="mb-0"><code>nav aria-label</code> | <code>pagination</code> | <code>page-item active</code></p>
                            </div>
        </div>

        <div class="col-12 col-xl-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <div>
                                        <h2 class="card-title">Tooltip</h2>
                                        <p class="page-subtitle mt-1">Berikan keterangan singkat pada aksi yang membutuhkan konteks tambahan.</p>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap gap-3">
                                    <button type="button" class="table-btn-action" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat detail peserta" aria-label="Contoh tooltip lihat">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn-custom btn-custom-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="Unduh data sebagai file">
                                        <i class="bi bi-download"></i> Arahkan kursor ke sini
                                    </button>
                                </div>
                                <hr>
                                <p class="mb-0"><code>data-bs-toggle="tooltip"</code> | <code>title="Keterangan singkat"</code></p>
                            </div>
        </div>

        <div class="col-12">
                            <div class="table-card-custom">
                                <div class="table-header-control">
                                    <div>
                                        <h2 class="card-title">Tabel</h2>
                                        <p class="page-subtitle mt-1">Gunakan pembungkus responsif dan badge untuk status.</p>
                                    </div>
                                    <button type="button" class="btn-custom btn-custom-primary"><i class="bi bi-plus-lg"></i>Tambah data</button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table-custom">
                                        <thead>
                                            <tr>
                                                <th>Nama peserta</th>
                                                <th>Jabatan</th>
                                                <th>Status</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="table-user-cell">
                                                        <span class="table-user-avatar d-inline-flex align-items-center justify-content-center text-white"><i class="bi bi-person"></i></span>
                                                        <div><div class="table-user-name">Ayu Lestari</div><div class="table-user-sub">ayu@example.test</div></div>
                                                    </div>
                                                </td>
                                                <td>Penata Kelola Perumahan</td>
                                                <td><span class="badge-table success">Terverifikasi</span></td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-1">
                                                        <button type="button" class="table-btn-action" aria-label="Lihat contoh"><i class="bi bi-eye"></i></button>
                                                        <button type="button" class="table-btn-action" aria-label="Edit contoh"><i class="bi bi-pencil"></i></button>
                                                        <button type="button" class="table-btn-action delete" aria-label="Hapus contoh"><i class="bi bi-trash"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="table-user-cell">
                                                        <span class="table-user-avatar d-inline-flex align-items-center justify-content-center text-white"><i class="bi bi-person"></i></span>
                                                        <div><div class="table-user-name">Bima Pratama</div><div class="table-user-sub">bima@example.test</div></div>
                                                    </div>
                                                </td>
                                                <td>Penata Kelola Perumahan</td>
                                                <td><span class="badge-table warning">Menunggu</span></td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-1">
                                                        <button type="button" class="table-btn-action" aria-label="Lihat contoh"><i class="bi bi-eye"></i></button>
                                                        <button type="button" class="table-btn-action" aria-label="Edit contoh"><i class="bi bi-pencil"></i></button>
                                                        <button type="button" class="table-btn-action delete" aria-label="Hapus contoh"><i class="bi bi-trash"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3">
                                    <code>table-card-custom</code> &gt; <code>table-responsive</code> &gt; <code>table-custom</code>
                                </div>
                            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.ui-reference-page [data-bs-toggle="tooltip"]').forEach(function (element) {
                            bootstrap.Tooltip.getOrCreateInstance(element, { customClass: 'ui-reference-tooltip' });
        });
    });
</script>
@endsection
