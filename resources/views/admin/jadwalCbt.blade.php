@extends('layouts.mainLayout')

@section('title', 'Jadwal Ujian | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
      <h1 class="page-title">Jadwal CBT Kompetensi Teknis</h1>
      <p class="page-subtitle">Penetapan sesi ujian, alokasi paket soal dan waktu pengerjaan</p>
    </div>
    <button class="btn-custom btn-custom-primary" type="button" data-bs-toggle="modal" data-bs-target="#tambahJadwalCbtModal">
      <i class="bi bi-plus-lg me-1"></i>Tambah
    </button>

    <div class="row">
      @if(session('success'))
        <div class="col-12 alert-custom alert-custom-success mt-3" role="alert">
          <i class="bi bi-check-circle-fill alert-custom-icon" aria-hidden="true"></i>
          <div class="alert-custom-content">
            {{ session('success') }}
          </div>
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
<!-- Table data section -->
<div class="table-card-custom">
  <div class="table-responsive">
    <table id="dataTable" class="table-custom w-100" data-datatable data-datatable-page-length="10">
      <thead>
        <tr>
          <th>No</th>
          <th>Peserta & NIP</th>
          <th>Jadwal Ujian</th>
          <th>Tanggal & Waktu Ujian</th>
          <th>Status</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; ?>
        @foreach($jadwalCbt as $j)
          <tr>
            <td class="text-center">{{ $no++ }}</td>
            <td><strong>{{ $j->peserta->nama }}</strong><br><small>{{ $j->peserta->nip }}</small></td>
            <td>
              <strong>Gelombang {{ $j->jadwalUjian->gelombang }}</strong>
              <br>
              <small class="text-muted">Tahun {{ $j->jadwalUjian->tahun }}</small>
            </td>
            <td>
              <strong>{{ $j->tanggal_ujian->translatedFormat('d F Y') }}</strong>
              <br>
              <small class="text-muted">
                {{ \Carbon\Carbon::parse($j->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->waktu_selesai)->format('H:i') }}
              </small>
            </td>
            <td>
                @php
                  $statusString = strtolower($j->status);
                  
                  $statusClass = match ($statusString) {
                    'terjadwal'          => 'primary',
                    'sedang berlangsung' => 'warning',
                    'menunggu hasil'     => 'danger',
                    'selesai'            => 'success',
                    default              => 'primary',
                  };
                @endphp
              
                <span class="badge-table {{ $statusClass }}">{{ ucfirst($j->status) }}</span>
              
                @if($statusString === 'selesai')
                  <span class="badge-table success">Poin: {{ number_format($j->total_skor, 2, ',', '.') }}</span>
                @endif
              </td>
              <td>
                <div class="d-flex justify-content-center gap-1">
                <button class="table-btn-action" 
                  title="Edit row" 
                  type="button" 
                  data-bs-toggle="modal" 
                  data-bs-target="#editJadwalUjianModal-{{ $j->id }}">
                  <i class="bi bi-pencil"></i>
                </button>
               
                <form action="{{ route('admin.jadwal-cbt.destroy', Crypt::encrypt($j->id)) }}" method="POST" style="display: inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="table-btn-action delete" title="Delete row" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>

        <!-- Modal Edit Jadwal Ujian -->
        <div class="modal fade modal-standard" id="editJadwalUjianModal-{{ $j->id }}" tabindex="-1" aria-labelledby="editJadwalUjianModalLabel-{{ $j->id }}" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-white">
              <div class="modal-header px-6 py-4 ">
                <h2 class="modal-title fs-5" id="editJadwalUjianModalLabel-{{ $j->id }}">Edit Data Jadwal Ujian</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <form action="{{ route('admin.jadwal-cbt.update', Crypt::encrypt($j->id)) }}" method="POST">
                @csrf 
                @method('PUT')
                
                <div class="modal-body">
                  <div class="row g-3">
                    <!-- Peserta -->
                    <div class="col-md-12" data-peserta-picker data-search-url="{{ route('admin.jadwal-cbt.peserta-search') }}">
                      <label for="peserta-search-edit-{{ $j->id }}" class="form-label">Peserta*</label>
                      <div class="recipient-picker-panel">
                        <div class="recipient-search">
                          <i class="bi bi-search" aria-hidden="true"></i>
                          <input
                            type="search"
                            id="peserta-search-edit-{{ $j->id }}"
                            data-peserta-search
                            value="{{ $j->peserta ? $j->peserta->nama . ' | ' . $j->peserta->nip : '' }}"
                            placeholder="Cari nama, NIP, atau email peserta..."
                            autocomplete="off"
                            aria-label="Cari nama, NIP, atau email peserta"
                            aria-autocomplete="list"
                            aria-controls="peserta-results-edit-{{ $j->id }}"
                            aria-expanded="false">
                          <input type="hidden" name="peserta_id" value="{{ $j->peserta?->id }}" data-peserta-value>
                        </div>
                        <div class="recipient-picker-toolbar">
                          <span class="recipient-picker-count" data-peserta-status aria-live="polite">
                            @if($j->peserta)
                              Peserta dipilih: {{ $j->peserta->nama }} | {{ $j->peserta->nip }}
                            @else
                              Ketik minimal 2 karakter untuk mencari peserta.
                            @endif
                          </span>
                        </div>
                        <div
                          class="recipient-list"
                          id="peserta-results-edit-{{ $j->id }}"
                          data-peserta-results
                          role="listbox"
                          aria-label="Hasil pencarian peserta"
                          hidden></div>
                      </div>
                    </div>

                    <!-- Jadwal Ujian -->
                    <div class="col-md-6">
                      <label for="jadwal_ujian_id_{{ $j->id }}" class="form-label">Jadwal Ujian*</label>
                      <input type="text" 
                        class="form-control form-control-custom" 
                        id="jadwalUjian" 
                        value="Gelombang {{ $j->jadwalUjian->gelombang }} - Tahun {{ $j->jadwalUjian->tahun }}" 
                        disabled>
        
                      <input type="hidden" 
                        name="jadwal_ujian_id" 
                        value="{{ $j->jadwal_ujian_id }}">
                    </div>

                     <!-- Status Ujian -->
                    <div class="col-md-6">
                      <label for="status" class="form-label">Status*</label>
                      <select class="form-control form-select-custom" id="status" name="status" required>
                        <option value="" disabled {{ old('status', $j->status) ? '' : 'selected' }}>Pilih Status Ujian...</option>

                        @foreach($listStatus as $key => $value)
                          <option value="{{ $key }}" {{ old('status', $j->status) == $key ? 'selected' : '' }}>
                            {{ $value }}
                          </option>
                        @endforeach
                      </select>
                    </div>
              
                    <!-- Tanggal Ujian -->
                    <div class="col-md-4">
                      <label for="tanggal_ujian_{{ $j->id }}" class="form-label">Tanggal*</label>
                      <input type="date" class="form-control" id="tanggal_ujian_{{ $j->id }}" name="tanggal_ujian" 
                             value="{{ old('tanggal_ujian', $j->tanggal_ujian ? $j->tanggal_ujian->format('Y-m-d') : '') }}" required>
                    </div>
              
                    <!-- Waktu Mulai -->
                    <div class="col-md-4">
                      <label for="waktu_mulai_{{ $j->id }}" class="form-label">Waktu Mulai*</label>
                      <input type="time" class="form-control" id="waktu_mulai_{{ $j->id }}" name="waktu_mulai" 
                             value="{{ old('waktu_mulai', $j->waktu_mulai ? \Carbon\Carbon::parse($j->waktu_mulai)->format('H:i') : '') }}" required>
                    </div>
              
                    <!-- Waktu Selesai -->
                    <div class="col-md-4">
                      <label for="waktu_selesai_{{ $j->id }}" class="form-label">Waktu Selesai*</label>
                      <input type="time" class="form-control" id="waktu_selesai_{{ $j->id }}" name="waktu_selesai" 
                             value="{{ old('waktu_selesai', $j->waktu_selesai ? \Carbon\Carbon::parse($j->waktu_selesai)->format('H:i') : '') }}" required>
                    </div>
              
                    <!-- Keterangan -->
                    <div class="col-md-12">
                      <label for="keterangan_{{ $j->id }}" class="form-label">Keterangan</label>
                      <textarea class="form-control" id="keterangan_{{ $j->id }}" name="keterangan" rows="3">{{ old('keterangan', $j->keterangan) }}</textarea>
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
        <!-- END Modal Edit Jadwal Ujian -->
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Jadwal Ujian -->
<div class="modal fade modal-standard" id="tambahJadwalCbtModal" tabindex="-1" aria-labelledby="tambahJadwalCbtModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-white">
      <div class="modal-header px-6 py-4 ">
        <h2 class="modal-title fs-5" id="tambahJadwalCbtModalLabel">Tambah Jadwal Cbt</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="{{ route('admin.jadwal-cbt.store') }}" method="POST">
        @csrf 
        <div class="modal-body">
          <div class="row g-3">
            <!-- Jadwal Ujian -->
            <div class="col-md-12">
                <label for="jadwalUjian" class="form-label">Jadwal Ujian</label>
                
                @if($jadwalUjian)
                    <input type="text" 
                        class="form-control form-control-custom" 
                        id="jadwalUjian" 
                        value="Gelombang {{ $jadwalUjian->gelombang }} - Tahun {{ $jadwalUjian->tahun }}" 
                        disabled>
            
                    <input type="hidden" 
                        name="jadwal_ujian_id" 
                        value="{{ $jadwalUjian->id }}">
                @else
                    <input type="text" 
                        class="form-control form-control-custom" 
                        id="jadwalUjian" 
                        value="" 
                        placeholder="Tidak terdapat jadwal ujian yang aktif" 
                        disabled>
                    
                    <input type="hidden" 
                        name="jadwal_ujian_id" 
                        value="">
                @endif
            </div>

            <!-- Tanggal Pelaksanaan -->
            <div class="col-md-4">
              <label for="tanggal" class="form-label">Tanggal*</label>
              <input type="date" 
                class="form-control form-control-custom" 
                id="tanggal" 
                name="tanggal_ujian" 
                required>
            </div>

            <!-- Waktu Mulai -->
            <div class="col-md-4">
              <label for="waktu_mulai" class="form-label">Waktu Mulai*</label>
              <input type="time" 
                class="form-control form-control-custom" 
                id="waktu_mulai" 
                name="waktu_mulai" 
                required> 
            </div>

            <!-- Waktu Selesai -->
            <div class="col-md-4">
              <label for="waktu_selesai" class="form-label">Waktu Selesai*</label>
              <input type="time" 
                class="form-control form-control-custom" 
                id="waktu_selesai" 
                name="waktu_selesai" 
                required> 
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

            <!-- Keterangan -->
            <div class="col-md-12">
              <label for="keterangan" class="form-label">Keterangan</label>
              <textarea 
                class="form-control form-control-custom" 
                  id="keterangan" 
                  name="keterangan" 
                  rows="3" 
                  placeholder="Masukkan keterangan tambahan..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn-custom btn-custom-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- END Modal Tambah Jadwal Ujian -->
@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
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
  });
</script>
@endsection
