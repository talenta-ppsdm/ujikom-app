@extends('layouts.mainLayout')

@section('title', 'Detail Wawancara | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
        <a href="{{ route('penguji.jadwal-wawancara.index') }}" >
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
        </a>
      <h1 class="page-title">Detail Verifikasi Kehadiran</h1>
      <p class="page-subtitle">Lengkapi kehadiran dan dokumentasi peserta wawancara</p>
    </div>

    <div class="row">
      @if(session('success'))
        <div class="col-12 alert alert-custom alert-custom-success mt-3" role="alert">
          <i class="bi bi-check-circle-fill alert-custom-icon" aria-hidden="true"></i>
          <div class="alert-custom-content">
            {{ session('success') }}
          </div>
          <button type="button" class="alert-custom-close" data-bs-dismiss="alert" aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
          </button>
        </div>
      @endif
  
      @if ($errors->any())
          <div class="col-12 alert alert-custom alert-custom-danger mt-3" role="alert">
              <i class="bi bi-exclamation-triangle-fill alert-custom-icon" aria-hidden="true"></i>
              <div class="alert-custom-content">
                @if ($errors->count() === 1)
                    {{ $errors->all()[0] }}
                @else
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
              </div>
              <button type="button" class="alert-custom-close" data-bs-dismiss="alert" aria-label="Tutup">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
              </button>
          </div>
      @endif
    </div>
</div>
@endsection

@section ('content')
<div class="col-12">
  <!-- DATA PESERTA -->
  <section class="ui-card mb-4" aria-label="Data peserta">
      <!-- Nama Peserta -->
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-3">
        <div class="d-flex align-items-center gap-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary p-3 fw-bold">#1</span>
            <div>
              <h2 class="h5 mb-1">{{ $peserta->nama }}</h2>
              <span class="small text-muted">NIP. {{ $peserta->nip}}</span>
            </div>
        </div>
      </div>

      <div class="row row-cols-1 row-cols-md-2 gx-md-4">
        <div class="col">
          <!-- Unit Kerja -->
          <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-building text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Unit Kerja</div>
                <div class="fw-semibold">{{ ucwords($peserta->unit) }}</div>
            </div>
          </div>
          <!-- Jabatan Saat Ini -->
          <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-briefcase text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Jabatan Saat ini</div>
                <div class="fw-semibold">{{ ucwords($peserta->jabatan) }} · {{ ucwords($peserta->golongan) }}</div>
            </div>
          </div>
          <!-- Tanggal wawancara -->
          <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-calendar3 text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Tanggal Wawancara</div>
                <div class="fw-semibold">{{ \Carbon\Carbon::parse($jadwalWawancara->tanggal)->format('d M Y') }}</div> 
            </div>
          </div>
          <!-- Nama Periode -->
          <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-hash text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Nama Periode</div>
                <div class="fw-semibold">Gelombang {{$jadwalUjian->gelombang}} Tahun {{$jadwalUjian->tahun}}</div>
            </div>
          </div>
      </div>

      <div class="col">
          <!-- Penilai Teknis -->
          <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-person text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Penilai Teknis</div>
                <div class="fw-semibold">{{ ucwords($jadwalWawancara->penguji->nama) }}</div>
            </div>
          </div>
          <!-- Jabatan yang Dituju -->
          <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-briefcase text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Jabatan yang Dituju</div>
                <div class="fw-semibold">Penata Kelola Perumahan {{ ucwords($pemberkasan->tujuan_jenjang) }}</div>
            </div>
          </div>
          <!-- Waktu Pelaksanaan -->
          <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-clock text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Waktu Pelaksanaan</div>
                <div class="fw-semibold">{{ $jadwalWawancara->jam_mulai }} - {{ $jadwalWawancara->jam_selesai }}</div>
            </div>
          </div>
          <!-- Online/Ofline -->
          <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-hash text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Online/Ofline</div>
                <div class="fw-semibold">{{ ucfirst($jadwalWawancara->metode) }}</div>
            </div>
          </div>
      </div>
      </div>
  </section>

  <!-- VERIFIKASI KEHADIRAN -->
  <section class="ui-card mb-4" aria-label="Verifikasi Kehadiran">
    <div class="attendance-verification-heading">
      <div>
          <h2 class="mb-1" id="assessment-title">Verifikasi Kehadiran</h2>
          <p class="small text-muted mb-0">Pastikan peserta hadir pada jadwal yang telah ditentukan.</p>
      </div>
    </div>

    <div>
      <form action="{{ route('timekeeper.jadwal-wawancara.verif-attendance.update', request()->route('id')) }}" method="POST" enctype="multipart/form-data">
        @csrf 
        @method('PUT')
        <div class="row">
          <!-- Kehadiran Penguji -->
          <div class="col-6 mb-3">
            <label for="kehadiran_penguji" class="form-label">Kehadiran Penguji*</label>
            <select class="form-control form-select-custom" 
              id="kehadiran_penguji" 
              name="kehadiran_penguji" 
              required>
              <option disabled @selected(empty($jadwalWawancara->kehadiran_penguji))>Pilih Jenis Kehadiran</option>
              <option value="hadir" @selected($jadwalWawancara->kehadiran_penguji === 'hadir')>Hadir</option>
              <option value="tidak hadir" @selected($jadwalWawancara->kehadiran_penguji === 'tidak hadir')>Tidak Hadir</option>
            </select>
          </div>

          <!-- Kehadiran Peserta -->
          <div class="col-6 mb-3">
            <label for="kehadiran_peserta" class="form-label">Kehadiran Peserta*</label>
            <select class="form-control form-select-custom" 
              id="kehadiran_peserta" 
              name="kehadiran_peserta" 
              required>
              <option disabled @selected(empty($jadwalWawancara->kehadiran_peserta))>Pilih Jenis Kehadiran</option>
              <option value="hadir" @selected($jadwalWawancara->kehadiran_peserta === 'hadir')>Hadir</option>
              <option value="tidak hadir" @selected($jadwalWawancara->kehadiran_peserta === 'tidak hadir')>Tidak Hadir</option>
            </select>
          </div>

          <!-- Jam Mulai Aktual -->
          <div class="col-6 mb-3">
            <label for="jam_mulai_aktual" class="form-label">Jam Mulai*</label>
            <input type="time" 
              class="form-control" 
              id="jam_mulai_aktual" 
              name="jam_mulai_aktual" 
              value="{{ $jadwalWawancara->jam_mulai_aktual }}" 
              required>
          </div>

          <!-- Jam Selesai Aktual -->
          <div class="col-6 mb-3">
            <label for="jam_selesai_aktual" class="form-label">Jam Selesai*</label>
            <input type="time" 
              class="form-control" 
              id="jam_selesai_aktual" 
              name="jam_selesai_aktual" 
              value="{{ $jadwalWawancara->jam_selesai_aktual }}" 
              required>
          </div>

        </div>

        <div class="documentation-section">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-3">
            <div>
              <h3 class="h5 mb-1">Foto Dokumentasi</h3>
              <p class="small text-muted mb-0">Unggah foto kegiatan wawancara. Foto yang sudah tersimpan tetap ditampilkan di sini.</p>
            </div>
            @if(!empty($jadwalWawancara->dokumentasi))
              <span class="documentation-count">
                <i class="bi bi-images" aria-hidden="true"></i>
                {{ count($jadwalWawancara->dokumentasi) }} foto tersimpan
              </span>
            @endif
          </div>

          @if(!empty($jadwalWawancara->dokumentasi))
            <div class="row g-3 mb-4">
              @foreach($jadwalWawancara->dokumentasi as $foto)
                <div class="col-6 col-md-4 col-xl-3">
                  <a class="documentation-photo" href="{{ asset('storage/' . $foto) }}" target="_blank" rel="noopener noreferrer" aria-label="Buka foto dokumentasi">
                    <img src="{{ asset('storage/' . $foto) }}" alt="Foto dokumentasi wawancara {{ $loop->iteration }}" loading="lazy">
                    <span><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Lihat foto</span>
                  </a>
                </div>
              @endforeach
            </div>
          @endif

          <label for="dokumentasi" class="documentation-upload">
            <span class="documentation-upload-icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
            <span class="fw-semibold">Pilih foto dokumentasi</span>
            <span class="small text-muted">Pilih hingga 10 foto · JPG, PNG, atau WEBP · Maks. 5 MB per foto</span>
            <input
              class="form-control mt-3"
              type="file"
              id="dokumentasi"
              name="dokumentasi[]"
              accept="image/jpeg,image/png,image/webp"
              multiple
            >
          </label>
          <div id="documentation-preview" class="row g-3 mt-1" aria-live="polite"></div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>
            Simpan Verifikasi
          </button>
        </div>
      </form>
    </div>
  </section>
</div>
@endsection

@section('scripts')
<script>
  (() => {
    const input = document.getElementById('dokumentasi');
    const preview = document.getElementById('documentation-preview');
    let previewUrls = [];

    input.addEventListener('change', () => {
      previewUrls.forEach((url) => URL.revokeObjectURL(url));
      previewUrls = [];
      preview.replaceChildren();

      Array.from(input.files).forEach((file) => {
        const url = URL.createObjectURL(file);
        previewUrls.push(url);

        const column = document.createElement('div');
        column.className = 'col-6 col-md-4 col-xl-3';

        const image = document.createElement('img');
        image.src = url;
        image.alt = `Pratinjau ${file.name}`;

        const name = document.createElement('p');
        name.className = 'small text-muted text-truncate mt-2 mb-0';
        name.textContent = file.name;

        column.append(image, name);
        preview.append(column);
      });
    });
  })();
</script>
@endsection