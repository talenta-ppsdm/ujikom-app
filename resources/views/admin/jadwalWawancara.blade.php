@extends('layouts.mainLayout')

@section('title', 'Jadwal Ujian | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
      <h1 class="page-title">Jadwal Wawancara Kompetensi Teknis</h1>
      <p class="page-subtitle">Penetapan sesi ujian, penguji dan waktu pelaksanaan</p>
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

@section('content')
<div class="col-12 jadwal-wawancara-page">
  <div class="schedule-tabs" role="tablist" aria-label="Tampilan jadwal wawancara">
    <button class="schedule-tab active" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-panel" type="button" role="tab" aria-controls="list-panel" aria-selected="true">
      Daftar Jadwal
    </button>
    <button class="schedule-tab" id="matrix-tab" data-bs-toggle="tab" data-bs-target="#matrix-panel" type="button" role="tab" aria-controls="matrix-panel" aria-selected="false">
      Matriks per Penguji Teknis
    </button>
  </div>

  <div class="tab-content">
    <section class="tab-pane fade" id="matrix-panel" role="tabpanel" aria-labelledby="matrix-tab" tabindex="0">
      <div class="matrix-toolbar">
        <div class="matrix-filters">
          <label class="visually-hidden" for="matrix-date-filter">Filter tanggal sesi</label>
          <select class="matrix-date-filter" id="matrix-date-filter">
            <option value="all">Semua tanggal</option>
            @foreach($matrixSesi as $sesi)
              <option value="{{ $sesi->tanggal }}">
                {{ \Carbon\Carbon::parse($sesi->tanggal)->locale('id')->translatedFormat('l, d M Y') }}
              </option>
            @endforeach
          </select>
          @foreach($matrixSesi as $sesi)
            <button type="button" class="matrix-date-chip" data-date-filter="{{ $sesi->tanggal }}">
              {{ \Carbon\Carbon::parse($sesi->tanggal)->locale('id')->translatedFormat('l, d M Y') }}
            </button>
          @endforeach
        </div>
        <div class="matrix-summary-actions">
          <span
            class="matrix-count"
            data-assessor-count="{{ $penguji->count() }}"
            data-assignment-count="{{ $matrixWawancara->count() }}">
            {{ $penguji->count() }} penilai · {{ $matrixSesi->count() }} sesi · {{ $matrixWawancara->count() }} peserta</span>
          <button type="button"
            class="btn-custom btn-custom-primary matrix-add-button"
            data-bs-toggle="modal"
            data-bs-target="#tambahJadwalWawancaraModal">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Jadwal
          </button>
        </div>
      </div>

      <div class="matrix-card">
        <div class="matrix-scroll">
          <table class="assessor-matrix">
            <thead>
              <tr>
                <th class="assessor-heading">Penguji Teknis</th>
                @foreach($matrixSesi as $sesiIndex => $sesi)
                  <th class="session-heading" data-session-date="{{ $sesi->tanggal }}">
                    <span class="session-date">{{ \Carbon\Carbon::parse($sesi->tanggal)->locale('id')->translatedFormat('l, d M Y') }}</span>
                    <span class="session-number">Sesi {{ $sesiIndex + 1 }}</span>
                    <span class="session-time">{{ \Carbon\Carbon::parse($sesi->jam_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($sesi->jam_selesai)->format('H:i') }}</span>
                  </th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @foreach($penguji as $penilaiTeknis)
                <tr>
                  <th scope="row" class="assessor-name">{{ $penilaiTeknis->nama }}</th>
                  @foreach($matrixSesi as $sesi)
                    @php
                      $pesertaTerjadwal = $matrixWawancara->first(
                        fn ($jadwal) => $jadwal->tanggal === $sesi->tanggal && $jadwal->penguji_id === $penilaiTeknis->id
                      );
                    @endphp
                    <td class="matrix-cell" data-session-date="{{ $sesi->tanggal }}">
                      @if($pesertaTerjadwal)
                        <div class="assigned-peserta">
                          <span>{{ $pesertaTerjadwal->peserta?->nama }}</span>
                          <div class="d-flex align-items-center gap-1">
                            <button
                              type="button"
                              class="table-btn-action"
                              title="Edit jadwal"
                              aria-label="Edit jadwal {{ $pesertaTerjadwal->peserta?->nama }}"
                              data-bs-toggle="modal"
                              data-bs-target="#editJadwalWawancaraModal-{{ $pesertaTerjadwal->id }}"
                            >
                              <i class="bi bi-pencil" aria-hidden="true"></i>
                            </button>
                            <form action="{{ route('admin.jadwal-wawancara.destroy', Crypt::encrypt($pesertaTerjadwal->id)) }}" method="POST" class="d-inline form-delete">
                              @csrf
                              @method('DELETE')
                              <button
                                type="submit"
                                class="table-btn-action delete btn-delete-custom"
                                title="Hapus"
                                aria-label="Hapus {{ $pesertaTerjadwal->peserta?->nama }} dari jadwal"
                              >
                                <i class="bi bi-trash" aria-hidden="true"></i>
                              </button>
                            </form>
                          </div>
                        </div>
                      @endif
                    </td>
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="tab-pane fade show active" id="list-panel" role="tabpanel" aria-labelledby="list-tab" tabindex="0">
      <div class="table-card-custom">
        <div class="list-toolbar">
          <div>
            <h2 class="list-title">Daftar Jadwal Wawancara</h2>
            <p class="list-description">Jadwal dari gelombang ujian yang masih aktif</p>
          </div>
          <button class="btn-custom btn-custom-primary" type="button" data-bs-toggle="modal" data-bs-target="#tambahJadwalWawancaraModal">
            <i class="bi bi-plus-lg me-1"></i>Tambah Jadwal
          </button>
        </div>
        @php
          $jadwalWawancaraAktif = $wawancara
            ->filter(fn ($jadwal) => $jadwal->jadwalUjian && $jadwal->jadwalUjian->status === 'aktif')
            ->values();
        @endphp
        <div class="table-responsive">
          <table id="dataTable" class="table-custom w-100" data-datatable data-datatable-page-length="10" data-datatable-actions="5">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th class="text-center">Tanggal/Jam</th>
                <th class="text-center">Peserta</th>
                <th class="text-center">Penguji</th>
                <th class="text-center">Metode</th>
                <th class="text-center">Status</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              @foreach($jadwalWawancaraAktif as $w)
              <tr>
                <td class="text-center">{{$no++}}</td>
                <td>
                  {{ \Carbon\Carbon::parse($w->tanggal)->translatedFormat('d F Y') }}
                  <br>
                  {{ \Carbon\Carbon::parse($w->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($w->jam_selesai)->format('H:i') }} 
                </td>
                <td>{{ $w->peserta->nama }}</td>
                <td>{{ $w->penguji->nama }}</td>
                <td class="text-center">{{ ucwords($w->metode) }}</td>
                <td class="text-center">{{ ucwords($w->status) }}</td>
                <td>
                  <div class="d-flex justify-content-center gap-1">
                    <button class="table-btn-action" 
                      title="Edit row" 
                      type="button" 
                      data-bs-toggle="modal" 
                      data-bs-target="#editJadwalWawancaraModal-{{ $w->id }}">
                      <i class="bi bi-pencil"></i>
                    </button>
                  
                    <form action="{{ route('admin.jadwal-wawancara.destroy', Crypt::encrypt($w->id)) }}" method="POST" class="d-inline form-delete" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="table-btn-action delete btn-delete-custom" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

    </section>
  </div>
</div>

<!-- Modal Edit Jadwal Ujian -->
@foreach($jadwalWawancaraAktif as $w)
<div class="modal fade modal-standard" id="editJadwalWawancaraModal-{{ $w->id }}" tabindex="-1" aria-labelledby="editJadwalWawancaraModalLabel-{{ $w->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-white">
      <div class="modal-header px-6 py-4 ">
        <h2 class="modal-title fs-5" id="editJadwalWawancaraModalLabel-{{ $w->id }}">Edit Data Jadwal Wawancara</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="{{ route('admin.jadwal-wawancara.update', Crypt::encrypt($w->id)) }}" method="POST">
        @csrf 
        @method('PUT')
        
        <div class="modal-body">
          <div class="row g-3">
            <!-- Peserta -->
            @php($selectedPeserta = $oldPeserta ?? $w->peserta)
            <div class="col-md-12" data-peserta-picker data-search-url="{{ route('admin.jadwal-cbt.peserta-search') }}">
              <label for="peserta-search-edit-{{ $w->id }}" class="form-label">Peserta*</label>
              <div class="recipient-picker-panel">
                <div class="recipient-search">
                  <i class="bi bi-search" aria-hidden="true"></i>
                  <input
                    type="search"
                    id="peserta-search-edit-{{ $w->id }}"
                    data-peserta-search
                    value="{{ $selectedPeserta ? $selectedPeserta->nama . ' | ' . $selectedPeserta->nip : '' }}"
                    placeholder="Cari nama, NIP, atau email peserta..."
                    autocomplete="off"
                    aria-label="Cari nama, NIP, atau email peserta"
                    aria-autocomplete="list"
                    aria-controls="peserta-results-edit-{{ $w->id }}"
                    aria-expanded="false">
                  <input type="hidden" name="peserta_id" value="{{ $selectedPeserta?->id }}" data-peserta-value>
                </div>
                <div class="recipient-picker-toolbar">
                  <span class="recipient-picker-count" data-peserta-status aria-live="polite">
                    @if($selectedPeserta)
                      Peserta dipilih: {{ $selectedPeserta->nama }} | {{ $selectedPeserta->nip }}
                    @else
                      Ketik minimal 2 karakter untuk mencari peserta.
                    @endif
                  </span>
                </div>
                <div
                  class="recipient-list"
                  id="peserta-results-edit-{{ $w->id }}"
                  data-peserta-results
                  role="listbox"
                  aria-label="Hasil pencarian peserta"
                  hidden></div>
              </div>
            </div>

            <!-- Penguji -->
            <div class="col-md-12">
              <label for="editPenguji-{{ $w->id }}" class="form-label">Penguji</label>
              <select class="form-control form-select-custom" id="editPenguji-{{ $w->id }}" name="penguji_id" required>
                <option disabled {{ old('penguji_id', $w->penguji_id) ? '' : 'selected' }}>Pilih Penguji...</option>
                
                @foreach($penguji as $p)
                  <option value="{{$p->id}}" {{ old('penguji_id', $w->penguji_id) == $p->id ? 'selected' : '' }}>
                    {{ $p->nama }} | {{ $p->nip }}
                  </option>
                @endforeach
                </select>
            </div>

            <!-- Timekeeper -->
            <div class="col-md-12">
              <label for="editTimekeeper-{{ $w->id }}" class="form-label">Timekeeper</label>
              <select class="form-control form-select-custom" id="editTimekeeper-{{ $w->id }}" name="timekeeper_id" required>
                <option disabled {{ old('timekeeper_id', $w->timekeeper_id) ? '' : 'selected' }}>Pilih Timekeeper...</option>
                
                @foreach($timekeeper as $tk)
                  <option value="{{$tk->id}}" {{ old('timekeeper_id', $w->timekeeper_id) == $tk->id ? 'selected' : '' }}>
                    {{ $tk->nama }} | {{ $tk->nip }}
                  </option>
                @endforeach
                </select>
            </div>


            <!-- Jadwal Ujian -->
            <div class="col-md-6">
              <label for="editJadwalUjian-{{ $w->id }}" class="form-label">Jadwal Ujian*</label>
              <input type="text" 
                class="form-control form-control-custom" 
                id="editJadwalUjian-{{ $w->id }}"
                value="Gelombang {{ $w->jadwalUjian->gelombang }} - Tahun {{ $w->jadwalUjian->tahun }}" 
                disabled>

              <input type="hidden" 
                name="jadwal_ujian_id" 
                value="{{ $w->jadwal_ujian_id }}">
            </div>

            <!-- Tanggal -->
            <div class="col-md-6">
              <label for="editTanggal-{{ $w->id }}" class="form-label">Tanggal</label>
              <input type="date" class="form-control form-control-custom" id="editTanggal-{{ $w->id }}" name="tanggal" value="{{ $w->tanggal }}" required>
            </div>

            <!-- Jam mulai -->
            <div class="col-md-6">
              <label for="editJamMulai-{{ $w->id }}" class="form-label">Jam Mulai</label>
              <input type="time" class="form-control form-control-custom" id="editJamMulai-{{ $w->id }}" name="jam_mulai" value="{{ $w->jam_mulai}}" required>
            </div>

            <!-- Jam selesai -->
            <div class="col-md-6">
              <label for="editJamSelesai-{{ $w->id }}" class="form-label">Jam Selesai</label>
              <input type="time" class="form-control form-control-custom" id="editJamSelesai-{{ $w->id }}" name="jam_selesai" value="{{ $w->jam_selesai}}" required>
            </div>

            <!-- metode -->
            <div class="col-md-4">
              <label for="editMetode-{{ $w->id }}" class="form-label">Metode</label>
              <select class="form-control form-select-custom" id="editMetode-{{ $w->id }}" name="metode" required>
                <option selected disabled>Pilih Metode...</option>
                <option value="online" {{ old('metode', $w->metode ?? '') == 'online' ? 'selected' : '' }}>Online</option>
                <option value="offline" {{ old('metode', $w->metode ?? '') == 'offline' ? 'selected' : '' }}>Offline</option>
                </select>
            </div>

            <!-- Lokasi/link -->
            <div class="col-md-8">
              <label for="editLokasiLink-{{ $w->id }}" class="form-label">Lokasi/link*</label>
              <input type="text" class="form-control form-control-custom" id="editLokasiLink-{{ $w->id }}" name="lokasi_link" value="{{ $w->lokasi_link }}" required>
            </div>
          </div>
        </div>
      
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn-custom btn-custom-primary">Ubah</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach
<!-- END Modal Edit Jadwal Ujian -->

<!-- Modal Tambah Jadwal Wawancara di Tampilan Matriks -->
<div class="modal fade modal-standard" id="tambahJadwalWawancaraModal" tabindex="-1" aria-labelledby="tambahJadwalWawancaraModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-white">
      <div class="modal-header px-6 py-4">
        <div>
          <h2 class="modal-title fs-5" id="tambahJadwalWawancaraModalLabel">Tambah Jadwal Wawancara</h2>
          <p class="mock-modal-context mb-0" id="mockModalContext">Pilih peserta dan waktu wawancara.</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form id="tambahJadwalWawancaraForm" action="{{ route('admin.jadwal-wawancara.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <!-- Gelombang -->
            <div class="col-md-6">
              <label for="mockJadwalUjian" class="form-label">Jadwal Ujian</label>

              @if($activeJadwalUjian)
                <input type="text"
                  class="form-control form-control-custom"
                  id="mockJadwalUjian"
                  value="Gelombang {{$activeJadwalUjian->gelombang}} - Tahun {{$activeJadwalUjian->tahun}}"
                  disabled>

                <input type="hidden"
                  name="jadwal_ujian_id"
                  value="{{$activeJadwalUjian->id}}"
                >
              @else
                <input type="text"
                  class="form-control form-control-custom"
                  id="mockJadwalUjian"
                  value="Tidak ada jadwal ujian aktif"
                  disabled>

                <input type="hidden"
                  name="jadwal_ujian_id"
                  value=""
                >
              @endif
            </div>

            <!-- Tanggal -->
            <div class="col-md-6">
              <label for="mockTanggal" class="form-label">Tanggal pelaksanaan</label>
              <input type="date" class="form-control form-control-custom" id="mockTanggal" name="tanggal" value="{{ old('tanggal') }}" required @disabled(!$activeJadwalUjian)>
            </div>

            <!-- Jam Mulai -->
            <div class="col-md-6">
              <label for="mockJamMulai" class="form-label">Jam mulai</label>
              <input type="time" class="form-control form-control-custom" id="mockJamMulai" name="jam_mulai" required>
            </div>

            <!-- Jam Selesai -->
            <div class="col-md-6">
              <label for="mockJamSelesai" class="form-label">Jam selesai</label>
              <input type="time" class="form-control form-control-custom" id="mockJamSelesai" name="jam_selesai" required>
            </div>

            <!-- Metode -->
            <div class="col-md-6">
              <label for="mockMetode" class="form-label">Metode*</label>
              <select class="form-control form-select-custom" id="mockMetode" name="metode" required>
                <option value="" disabled @selected(old('metode') === null)>Pilih Metode...</option>
                <option value="online" @selected(old('metode') === 'online')>Online</option>
                <option value="offline" @selected(old('metode') === 'offline')>Offline</option>
              </select>
            </div>

            <!-- Lokasi/link -->
            <div class="col-md-6">
              <label for="mockLokasiLink" class="form-label">Lokasi/link*</label>
              <input type="text" class="form-control form-control-custom" id="mockLokasiLink" name="lokasi_link" value="{{ old('lokasi_link') }}" placeholder="Masukkan lokasi atau link..." required>
            </div>

            <!-- Penguji -->
            <div class="col-md-12">
              <label for="mockPenguji" class="form-label">Penguji*</label>
              <select class="form-control form-select-custom" id="mockPenguji" name="penguji_id" required @disabled(!$activeJadwalUjian)>
                <option value="" disabled @selected(old('penguji_id') === null)>Pilih Penguji...</option>
                @foreach($penguji as $p)
                  <option value="{{$p->id}}" @selected(old('penguji_id') == $p->id)>{{ $p->nama }} | {{ $p->nip }}</option>
                @endforeach
              </select>
            </div>

            <!-- Timekeeper -->
            <div class="col-md-12">
              <label for="mockTimekeeper" class="form-label">Timekeeper*</label>
              <select class="form-control form-select-custom" id="mockTimekeeper" name="timekeeper_id" required>
                <option value="" disabled @selected(old('timekeeper_id') === null)>Pilih Timekeeper...</option>
                @foreach($timekeeper as $tk)
                  <option value="{{$tk->id}}" @selected(old('timekeeper_id') == $tk->id)>{{ $tk->nama }} | {{ $tk->nip }}</option>
                @endforeach
              </select>
            </div>

            <!-- Peserta -->
            <div class="col-md-12" data-peserta-picker data-search-url="{{ route('admin.jadwal-cbt.peserta-search') }}">
              <label for="peserta-search-create" class="form-label">Peserta*</label>
              <div class="recipient-picker-panel">
                <div class="recipient-search">
                  <i class="bi bi-search" aria-hidden="true"></i>
                  <input
                    type="search"
                    id="peserta-search-create"
                    data-peserta-search
                    value="{{ $oldPeserta ? $oldPeserta->nama . ' | ' . $oldPeserta->nip : '' }}"
                    placeholder="Cari nama, NIP, atau email peserta..."
                    autocomplete="off"
                    aria-label="Cari nama, NIP, atau email peserta"
                    aria-autocomplete="list"
                    aria-controls="peserta-results-create"
                    aria-expanded="false">
                  <input type="hidden" name="peserta_id" value="{{ $oldPeserta?->id }}" data-peserta-value>
                </div>
                <div class="recipient-picker-toolbar">
                  <span class="recipient-picker-count" data-peserta-status aria-live="polite">
                    @if($oldPeserta)
                      Peserta dipilih: {{ $oldPeserta->nama }} | {{ $oldPeserta->nip }}
                    @else
                      Ketik minimal 2 karakter untuk mencari peserta.
                    @endif
                  </span>
                </div>
                <div
                  class="recipient-list"
                  id="peserta-results-create"
                  data-peserta-results
                  role="listbox"
                  aria-label="Hasil pencarian peserta"
                  hidden></div>
              </div>
            </div>

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn-custom btn-custom-primary" @disabled(!$activeJadwalUjian)>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const dateFilter = document.getElementById('matrix-date-filter');

    document.querySelectorAll('[data-peserta-picker]').forEach(function (picker) {
      const searchInput = picker.querySelector('[data-peserta-search]');
      const pesertaInput = picker.querySelector('[data-peserta-value]');
      const status = picker.querySelector('[data-peserta-status]');
      const results = picker.querySelector('[data-peserta-results]');
      const form = picker.closest('form');
      let debounceTimer;
      let activeRequest;
      let requestSequence = 0;

      function showMessage(message) {
        results.textContent = '';
        const emptyMessage = document.createElement('p');
        emptyMessage.className = 'recipient-list-empty';
        emptyMessage.textContent = message;
        results.appendChild(emptyMessage);
        results.hidden = false;
        searchInput.setAttribute('aria-expanded', 'true');
      }

      function renderPeserta(pesertaList, sequence) {
        results.textContent = '';

        pesertaList.forEach(function (peserta) {
          const option = document.createElement('button');
          option.type = 'button';
          option.className = 'recipient-person recipient-person-option';
          option.setAttribute('role', 'option');

          const copy = document.createElement('span');
          copy.className = 'recipient-person-copy';

          const name = document.createElement('span');
          name.className = 'recipient-person-name';
          name.textContent = peserta.nama;

          const details = document.createElement('span');
          details.className = 'recipient-person-email';
          details.textContent = `NIP. ${peserta.nip}${peserta.email ? ` · ${peserta.email}` : ''}`;

          copy.append(name, details);
          option.appendChild(copy);
          option.addEventListener('click', function () {
            if (sequence !== requestSequence) {
              return;
            }

            pesertaInput.value = peserta.id;
            searchInput.value = `${peserta.nama} | ${peserta.nip}`;
            searchInput.setCustomValidity('');
            status.textContent = `Peserta dipilih: ${peserta.nama} | ${peserta.nip}`;
            results.hidden = true;
            searchInput.setAttribute('aria-expanded', 'false');
          });
          results.appendChild(option);
        });

        results.hidden = pesertaList.length === 0;
        searchInput.setAttribute('aria-expanded', pesertaList.length > 0 ? 'true' : 'false');
        status.textContent = `${pesertaList.length} hasil ditampilkan. Pilih salah satu peserta.`;
      }

      searchInput.addEventListener('input', function () {
        const sequence = ++requestSequence;
        const term = searchInput.value.trim();
        pesertaInput.value = '';
        searchInput.setCustomValidity('');
        clearTimeout(debounceTimer);
        results.textContent = '';
        results.hidden = true;
        searchInput.setAttribute('aria-expanded', 'false');

        if (activeRequest) {
          activeRequest.abort();
          activeRequest = null;
        }

        if (term.length < 2) {
          status.textContent = 'Ketik minimal 2 karakter untuk mencari peserta.';
          return;
        }

        status.textContent = 'Mencari peserta...';
        debounceTimer = setTimeout(async function () {
          const controller = new AbortController();
          activeRequest = controller;

          try {
            const response = await fetch(`${picker.dataset.searchUrl}?q=${encodeURIComponent(term)}`, {
              headers: { Accept: 'application/json' },
              signal: controller.signal,
            });

            if (!response.ok) {
              throw new Error(`Pencarian peserta gagal (${response.status}).`);
            }

            const payload = await response.json();
            if (sequence !== requestSequence) {
              return;
            }

            if (!Array.isArray(payload.data)) {
              throw new Error('Respons pencarian peserta tidak valid.');
            }

            if (payload.data.length === 0) {
              showMessage('Peserta tidak ditemukan.');
              status.textContent = 'Tidak ada peserta yang cocok.';
              return;
            }

            renderPeserta(payload.data, sequence);
          } catch (error) {
            if (error.name === 'AbortError' || sequence !== requestSequence) {
              return;
            }

            console.error('Pencarian peserta gagal:', error);
            showMessage('Pencarian gagal. Silakan coba lagi.');
            status.textContent = 'Pencarian peserta gagal.';
          }
        }, 300);
      });

      form.addEventListener('submit', function (event) {
        if (!pesertaInput.value) {
          event.preventDefault();
          searchInput.setCustomValidity('Pilih peserta dari hasil pencarian.');
          searchInput.reportValidity();
        }
      });
    });

    function filterSessions(date) {
      document.querySelectorAll('[data-session-date]').forEach(function (item) {
        item.hidden = date !== 'all' && item.dataset.sessionDate !== date;
      });
      document.querySelectorAll('.matrix-date-chip').forEach(function (chip) {
        chip.classList.toggle('is-active', date !== 'all' && chip.dataset.dateFilter === date);
      });
    }

    dateFilter.addEventListener('change', function () {
      filterSessions(dateFilter.value);
    });

    document.querySelector('.matrix-filters').addEventListener('click', function (event) {
      const chip = event.target.closest('.matrix-date-chip');
      if (!chip) {
        return;
      }

      dateFilter.value = chip.dataset.dateFilter;
      filterSessions(dateFilter.value);
    });

    document.getElementById('list-tab').addEventListener('shown.bs.tab', function () {
      if (typeof DataTable !== 'undefined') {
        DataTable('#dataTable').columns.adjust();
      }
    });
  });
</script>
@endsection