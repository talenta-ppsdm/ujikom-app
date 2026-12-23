@extends('layouts.mainLayout')

@section('title', 'Data Pengumuman | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
      <h1 class="page-title">Data Pengumuman</h1>
    </div>
    
    <button class="btn-custom btn-custom-primary" type="button" data-bs-toggle="modal" data-bs-target="#tambahPengumumanModal">
      <i class="bi bi-plus-lg me-1"></i>Tambah
    </button>

    @if(session('success'))
        <div class="alert alert-custom alert-custom-success mt-3 w-100" role="alert">
          <i class="bi bi-check-circle-fill alert-custom-icon" aria-hidden="true"></i>
          <div class="alert-custom-content">{{ session('success') }}</div>
          <button type="button" class="alert-custom-close" data-bs-dismiss="alert" aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
          </button>
        </div>
    @endif
  
    @if(session('error'))
        <div class="alert alert-custom alert-custom-danger mt-3 w-100" role="alert">
          <i class="bi bi-exclamation-triangle-fill alert-custom-icon" aria-hidden="true"></i>
          <div class="alert-custom-content">{{ session('error') }}</div>
          <button type="button" class="alert-custom-close" data-bs-dismiss="alert" aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
          </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-custom alert-custom-danger mt-3 w-100" role="alert">
          <i class="bi bi-exclamation-triangle-fill alert-custom-icon" aria-hidden="true"></i>
          <div class="alert-custom-content">{{ $errors->first() }}</div>
          <button type="button" class="alert-custom-close" data-bs-dismiss="alert" aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
          </button>
        </div>
    @endif
</div>
@endsection

@section('content')
<div class="table-card-custom">
  <div class="table-responsive">
    <table id="dataTable" class="table-custom w-100" data-datatable data-datatable-page-length="10" data-datatable-actions="5">
      <thead>
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Status</th>
          <th>Tanggal Terbit</th>
          <th>Tanggal Berakhir</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; ?>
        @foreach($pengumuman as $p)
        <tr>
          @php
          $statusBadgeClass = match(strtolower($p->status)){
            'aktif' => 'ui-badge-success',
            'nonaktif' => 'ui-badge-danger',
          } 
          @endphp
          <td class="table-order-id">{{ $no++ }}</td>
          <td>{{ ucwords($p->judul) }}</td>
          <td>
            <span class="badge-table {{ $statusBadgeClass }}">{{ ucfirst( $p->status) }}</span>
          </td>
          <td>{{ $p->tgl_terbit->translatedFormat('d F Y') }}</td>
          <td>{{ $p->tgl_berakhir }}</td>
          <td>
            <div class="d-flex justify-content-center gap-1">
              <!-- Btn Add -->
              <button class="table-btn-action" title="View Pengumuman" type="button" data-bs-toggle="modal" data-bs-target="#viewPengumumanModal-{{ $p->id }}"><i class="bi bi-eye"></i></button>

              <!-- Btn Edit -->
              <button class="table-btn-action" title="Edit Soal" type="button" data-bs-toggle="modal" data-bs-target="#editPengumumanModal-{{ $p->id }}"><i class="bi bi-pencil"></i></button>

              <!-- Btn Delete -->
              <form action="{{ route('admin.pengumuman.destroy', Crypt::encrypt($p->id)) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="table-btn-action delete" title="Delete row" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>

        <!-- Modal View Pengumuman -->
        <div class="modal fade modal-standard" id="viewPengumumanModal-{{ $p->id }}" tabindex="-1" aria-labelledby="viewPengumumanModalLabel-{{ $p->id }}" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered announcement-detail-dialog">
            <div class="modal-content bg-white">
              <div class="modal-header announcement-detail-header">
                <div class="announcement-detail-heading">
                  <span class="announcement-detail-heading-icon"><i class="bi bi-megaphone"></i></span>
                  <h2 class="modal-title" id="viewPengumumanModalLabel-{{ $p->id }}">Detail Pengumuman</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body announcement-detail-body">
                <h3 class="announcement-detail-title">{{ ucwords($p->judul) }}</h3>
                <div class="announcement-detail-badges">
                  <span class="announcement-detail-badge announcement-detail-status {{ strtolower($p->status) === 'aktif' ? 'is-active' : 'is-inactive' }}">{{ ucfirst($p->status) }}</span>
                </div>

                <div class="announcement-detail-meta">
                  <div class="announcement-detail-row">
                    <span class="announcement-detail-row-icon"><i class="bi bi-calendar-event"></i></span>
                    <div>
                      <div class="announcement-detail-label">Tanggal Terbit</div>
                      <div class="announcement-detail-value">{{ $p->tgl_terbit ? \Carbon\Carbon::parse($p->tgl_terbit)->format('Y-m-d') : '-' }}</div>
                    </div>
                  </div>
                  <div class="announcement-detail-row">
                    <span class="announcement-detail-row-icon"><i class="bi bi-calendar-check"></i></span>
                    <div>
                      <div class="announcement-detail-label">Tanggal Berakhir</div>
                      <div class="announcement-detail-value">{{ $p->tgl_berakhir ? \Carbon\Carbon::parse($p->tgl_berakhir)->format('Y-m-d') : '-' }}</div>
                    </div>
                  </div>
                  <div class="announcement-detail-row">
                    <span class="announcement-detail-row-icon"><i class="bi bi-person"></i></span>
                    <div>
                      <div class="announcement-detail-label">Kepada</div>
                      <div class="announcement-detail-value">{{ $p->penerima_count }} peserta</div>
                    </div>
                  </div>
                </div>
  
                <div class="announcement-detail-content">
                  <div class="announcement-detail-content-heading">
                    <span class="announcement-detail-row-icon"><i class="bi bi-megaphone"></i></span>
                    <div class="announcement-detail-label">Konten Pengumuman</div>
                  </div>
                  <div class="announcement-detail-message">{{ $p->konten }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- END Modal View Pengumuman -->

        <!-- Modal Edit Pengumuman -->
        <div class="modal fade modal-standard" id="editPengumumanModal-{{ $p->id }}" tabindex="-1" aria-labelledby="editPengumumanModalLabel-{{ $p->id }}" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-white">
              <!-- Header Modal -->
              <div class="modal-header px-6 py-4 ">
                 <h2 class="modal-title fs-5" id="editPengumumanModalLabel">Edit Pengumuman</h2>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
               </div>

               <!-- Content Modal -->
               <form id="editPengumumanForm-{{ $p->id }}" action="{{ route('admin.pengumuman.update', Crypt::encrypt($p->id)) }}" method="POST">
               @csrf 
               @method('PUT')
                 <div class="modal-body">
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label for="tgl_terbit" class="form-label">Tanggal Terbit*</label>
                        <input type="date" class="form-control" id="tgl_terbit" name="tgl_terbit" value="{{ $p->tgl_terbit?->format('Y-m-d') }}" required>
                      </div>

                      <div class="col-md-6">
                        <label for="tgl_berakhir" class="form-label">Tanggal Berakhir*</label>
                        <input type="date" class="form-control" id="tgl_berakhir" name="tgl_berakhir" value="{{ $p->tgl_berakhir?->format('Y-m-d') }}">
                      </div>

                      <div class="col-md-12">
                        <label for="judul" class="form-label">Judul*</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="{{ $p->judul }}">
                      </div>

                      <div class="col-md-12">
                        <label for="konten" class="form-label">Konten*</label>
                        <textarea class="form-control-custom" id="konten" name="konten" rows="5" required>{{$p->konten}}</textarea>
                      </div>

                      <!-- Penerima Pengumuman -->
                      <div class="col-md-12">
                        @php($selectedPesertaIds = $p->penerima->pluck('peserta_id')->all())
                        @php($allPesertaSelected = $allPesertaCount > 0 && count($selectedPesertaIds) === $allPesertaCount)
                        <div
                          class="recipient-target"
                          data-recipient-picker
                          data-form-id="editPengumumanForm-{{ $p->id }}"
                          data-search-url="{{ route('admin.pengumuman.peserta-search') }}"
                          data-selected-url="{{ route('admin.pengumuman.peserta-selected') }}"
                          data-total-count="{{ $allPesertaCount }}"
                          data-select-all="{{ $allPesertaSelected ? 'true' : 'false' }}"
                          data-selected-ids="{{ json_encode($allPesertaSelected ? [] : $selectedPesertaIds) }}">
                          <div class="recipient-target-label">Penerima Pengumuman</div>
                          <div class="recipient-picker">
                            <div class="recipient-picker-panel">
                              <div class="recipient-search">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input
                                  type="search"
                                  data-recipient-search
                                  placeholder="Cari nama, NIP, atau email peserta..."
                                  autocomplete="off"
                                  aria-label="Cari nama, NIP, atau email peserta">
                              </div>

                              <div class="recipient-picker-toolbar">
                                <span class="recipient-picker-count" aria-live="polite">
                                  <span data-recipient-count>{{ $p->penerima_count }}</span> peserta dipilih
                                </span>
                                <button type="button" class="recipient-select-all" data-recipient-select-all aria-pressed="false">
                                  Pilih Semua Peserta
                                </button>
                              </div>

                              <div class="recipient-list" data-recipient-results hidden></div>
                              <p class="recipient-list-empty" data-recipient-status aria-live="polite">
                                Ketik minimal 2 karakter untuk mencari peserta.
                              </p>
                              <div class="recipient-selected-target">
                                <div class="recipient-target-label">Peserta terpilih</div>
                                <div class="recipient-list" data-recipient-selected-list hidden></div>
                                <p class="recipient-list-empty" data-recipient-selected-empty aria-live="polite">
                                  Belum ada peserta dipilih.
                                </p>
                                <button type="button" class="recipient-select-all" data-recipient-selected-more hidden>
                                  Tampilkan penerima lainnya
                                </button>
                              </div>
                            </div>
                          </div>
                          <input type="hidden" name="select_all" value="{{ $allPesertaSelected ? '1' : '0' }}" data-recipient-all-input form="editPengumumanForm-{{ $p->id }}">
                        </div>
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
        <!-- END Modal Edit Pengumuman -->
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

<!-- Modal Tambah Pengumuman -->
<div class="modal fade modal-standard" id="tambahPengumumanModal" tabindex="-1" aria-labelledby="tambahPengujiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-white">
      <!-- Header Modal -->
      <div class="modal-header px-6 py-4 ">
        <h2 class="modal-title fs-5" id="tambahPengumumanModalLabel">Tambah</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <!-- Content Modal -->
      <form id="createPengumumanForm" action="{{ route('admin.pengumuman.store') }}" method="POST">
        @csrf 
        <div class="modal-body">
          <div class="row g-3">
            <!-- Tanggal Terbit -->
            <div class="col-md-6">
              <label for="tgl_terbit" class="form-label">Tanggal Terbit*</label>
              <input type="date" name="tgl_terbit" id="tgl_terbit" class="form-control" required>
            </div>

            <!-- Tanggal Berakhir -->
            <div class="col-md-6">
              <label for="tgl_berakhir" class="form-label">Tanggal Berakhir</label>
              <input type="date" class="form-control" id="tgl_berakhir" name="tgl_berakhir">
            </div>

            <!-- Judul -->
            <div class="col-md-12">
              <label for="judul" class="form-label">Judul*</label>
              <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul pengumuman" required>
            </div>

            <!-- Konten -->
            <div class="col-md-12">
              <label for="konten" class="form-label">Konten*</label>
              <textarea class="form-control-custom" id="konten" name="konten" rows="5" required></textarea>
            </div>

            <!-- Penerima Pengumuman -->
            <div class="col-md-12">
                <div
                  class="recipient-target"
                  data-recipient-picker
                  data-form-id="createPengumumanForm"
                  data-search-url="{{ route('admin.pengumuman.peserta-search') }}"
                  data-selected-url="{{ route('admin.pengumuman.peserta-selected') }}"
                  data-total-count="{{ $allPesertaCount }}"
                  data-select-all="false"
                  data-selected-ids="[]">
                    <div class="recipient-target-label">Penerima Pengumuman</div>
                    <div class="recipient-picker">
                        <div class="recipient-picker-panel">
                            <div class="recipient-search">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <input
                                  type="search"
                                  data-recipient-search
                                  placeholder="Cari nama, NIP, atau email peserta..."
                                  autocomplete="off"
                                  aria-label="Cari nama, NIP, atau email peserta">
                            </div>

                            <div class="recipient-picker-toolbar">
                                <span class="recipient-picker-count" aria-live="polite">
                                    <span data-recipient-count>0</span> peserta dipilih
                                </span>
                                <button type="button" class="recipient-select-all" data-recipient-select-all aria-pressed="false">
                                    Pilih Semua Peserta
                                </button>
                            </div>

                            <div class="recipient-list" data-recipient-results hidden></div>
                            <p class="recipient-list-empty" data-recipient-status aria-live="polite">
                                Ketik minimal 2 karakter untuk mencari peserta.
                            </p>
                            <div class="recipient-selected-target">
                                <div class="recipient-target-label">Peserta terpilih</div>
                                <div class="recipient-list" data-recipient-selected-list hidden></div>
                                <p class="recipient-list-empty" data-recipient-selected-empty aria-live="polite">
                                    Belum ada peserta dipilih.
                                </p>
                                <button type="button" class="recipient-select-all" data-recipient-selected-more hidden>
                                    Tampilkan penerima lainnya
                                </button>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="select_all" value="0" data-recipient-all-input form="createPengumumanForm">
                </div>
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
<!-- END Modal Tambah Pengumuman -->

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-recipient-picker]').forEach((picker) => {
    const searchInput = picker.querySelector('[data-recipient-search]');
    const results = picker.querySelector('[data-recipient-results]');
    const status = picker.querySelector('[data-recipient-status]');
    const count = picker.querySelector('[data-recipient-count]');
    const selectedList = picker.querySelector('[data-recipient-selected-list]');
    const selectedEmpty = picker.querySelector('[data-recipient-selected-empty]');
    const selectedMore = picker.querySelector('[data-recipient-selected-more]');
    const selectAllButton = picker.querySelector('[data-recipient-select-all]');
    const selectAllInput = picker.querySelector('[data-recipient-all-input]');
    const form = document.getElementById(picker.dataset.formId);
    if (!form) throw new Error('Formulir penerima pengumuman tidak ditemukan.');
    const totalCount = Number(picker.dataset.totalCount || 0);
    const selectedIds = new Set(JSON.parse(picker.dataset.selectedIds || '[]').map(String));
    const participantsById = new Map();
    const excludedIds = new Set();
    let selectedOrder = Array.from(selectedIds);
    let selectAll = picker.dataset.selectAll === 'true';
    let selectedDisplayLimit = 20;
    let loadingSelected = false;
    let selectedLoadError = '';
    let debounceTimer;
    let activeRequest;
    let requestSequence = 0;

    const selectedCount = () => selectAll ? totalCount - excludedIds.size : selectedIds.size;

    const syncRecipientInputs = () => {
      selectAllInput.value = selectAll ? '1' : '0';
      form.querySelectorAll('[data-recipient-submission-input]').forEach((input) => input.remove());

      const values = selectAll
        ? Array.from(excludedIds, (id) => ['peserta_exclude_ids[]', id])
        : Array.from(selectedIds, (id) => ['peserta_ids[]', id]);

      values.forEach(([name, value]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        input.dataset.recipientSubmissionInput = '';
        form.appendChild(input);
      });
    };

    const createPersonRow = (participant, checked, onChange) => {
      const label = document.createElement('label');
      label.className = 'recipient-person';

      const checkbox = document.createElement('input');
      checkbox.type = 'checkbox';
      checkbox.value = participant.id;
      checkbox.checked = checked;
      checkbox.addEventListener('change', () => onChange(checkbox.checked));

      const copy = document.createElement('span');
      copy.className = 'recipient-person-copy';

      const name = document.createElement('span');
      name.className = 'recipient-person-name';
      name.textContent = participant.nama;

      const details = document.createElement('span');
      details.className = 'recipient-person-email';
      details.textContent = `NIP. ${participant.nip}${participant.email ? ` · ${participant.email}` : ''}`;

      copy.append(name, details);
      label.append(checkbox, copy);
      return label;
    };

    const renderSelected = () => {
      selectedList.replaceChildren();

      if (selectAll) {
        selectedList.hidden = true;
        selectedEmpty.hidden = false;
        selectedEmpty.textContent = excludedIds.size
          ? `Semua peserta dipilih kecuali ${excludedIds.size} peserta yang tidak dicentang.`
          : `Semua ${totalCount} peserta dipilih.`;
        selectedMore.hidden = true;
        return;
      }

      const idsToShow = selectedOrder
        .filter((id) => selectedIds.has(id))
        .slice(0, selectedDisplayLimit);
      const participants = idsToShow
        .map((id) => participantsById.get(id))
        .filter(Boolean);

      participants.forEach((participant) => {
        selectedList.appendChild(createPersonRow(participant, true, (checked) => {
          if (checked) return;
          selectedIds.delete(String(participant.id));
          selectedOrder = selectedOrder.filter((id) => id !== String(participant.id));
          updateSelection();
        }));
      });

      selectedList.hidden = participants.length === 0;
      selectedEmpty.hidden = participants.length > 0;
      if (selectedIds.size === 0) {
        selectedEmpty.textContent = 'Belum ada peserta dipilih.';
      } else if (participants.length === 0) {
        selectedEmpty.textContent = loadingSelected
          ? 'Memuat peserta terpilih...'
          : selectedLoadError || 'Data peserta terpilih belum dimuat.';
      }

      selectedMore.hidden = selectedIds.size <= selectedDisplayLimit;
      selectedMore.disabled = loadingSelected;
      selectedMore.textContent = loadingSelected
        ? 'Memuat peserta...'
        : `Tampilkan penerima lainnya (${Math.max(0, selectedIds.size - selectedDisplayLimit)})`;
    };

    const updateSelection = () => {
      const currentCount = selectedCount();
      count.textContent = currentCount;
      selectAllButton.textContent = currentCount === totalCount && totalCount > 0
        ? 'Batalkan Pilihan'
        : 'Pilih Semua Peserta';
      selectAllButton.setAttribute('aria-pressed', String(totalCount > 0 && currentCount === totalCount));
      selectAllButton.disabled = totalCount === 0;
      syncRecipientInputs();

      results.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
        const id = String(checkbox.value);
        checkbox.checked = selectAll ? !excludedIds.has(id) : selectedIds.has(id);
      });

      if (currentCount > 0) searchInput.setCustomValidity('');
      renderSelected();
    };

    const showMessage = (message) => {
      results.replaceChildren();
      results.hidden = true;
      status.textContent = message;
    };

    const renderParticipants = (participants) => {
      results.replaceChildren();

      participants.forEach((participant) => {
        const id = String(participant.id);
        participantsById.set(id, participant);
        const checkboxChecked = selectAll ? !excludedIds.has(id) : selectedIds.has(id);
        const person = createPersonRow(participant, checkboxChecked, (checked) => {
          if (selectAll) {
            if (checked) excludedIds.delete(id);
            else excludedIds.add(id);
          } else if (checked) {
            selectedIds.add(id);
            selectedOrder = [id, ...selectedOrder.filter((selectedId) => selectedId !== id)];
          } else {
            selectedIds.delete(id);
            selectedOrder = selectedOrder.filter((selectedId) => selectedId !== id);
          }
          updateSelection();
        });
        results.appendChild(person);
      });

      results.hidden = participants.length === 0;
      status.textContent = participants.length
        ? `${participants.length} hasil ditampilkan. Cari lagi untuk menemukan peserta lainnya.`
        : 'Peserta tidak ditemukan.';
      updateSelection();
    };

    const loadSelectedParticipants = async () => {
      if (loadingSelected || selectAll || selectedIds.size === 0) {
        renderSelected();
        return;
      }

      const ids = selectedOrder
        .filter((id) => selectedIds.has(id) && !participantsById.has(id))
        .slice(0, selectedDisplayLimit);
      if (ids.length === 0) {
        renderSelected();
        return;
      }

      loadingSelected = true;
      renderSelected();
      try {
        const query = ids.map((id) => `ids[]=${encodeURIComponent(id)}`).join('&');
        const response = await fetch(`${picker.dataset.selectedUrl}?${query}`, {
          headers: { Accept: 'application/json' },
        });
        if (!response.ok) throw new Error(`Memuat peserta terpilih gagal (${response.status}).`);

        const payload = await response.json();
        if (!Array.isArray(payload.data)) throw new Error('Respons peserta terpilih tidak valid.');
        payload.data.forEach((participant) => participantsById.set(String(participant.id), participant));
        selectedLoadError = '';
      } catch (error) {
        selectedLoadError = error.message || 'Memuat peserta terpilih gagal.';
      } finally {
        loadingSelected = false;
        renderSelected();
      }
    };

    searchInput.addEventListener('input', () => {
      const sequence = ++requestSequence;
      const term = searchInput.value.trim();
      clearTimeout(debounceTimer);

      if (activeRequest) {
        activeRequest.abort();
        activeRequest = null;
      }

      if (term.length < 2) {
        showMessage('Ketik minimal 2 karakter untuk mencari peserta.');
        return;
      }

      showMessage('Mencari peserta...');
      debounceTimer = setTimeout(async () => {
        const controller = new AbortController();
        activeRequest = controller;

        try {
          const response = await fetch(`${picker.dataset.searchUrl}?q=${encodeURIComponent(term)}`, {
            headers: { Accept: 'application/json' },
            signal: controller.signal,
          });
          if (!response.ok) throw new Error(`Pencarian peserta gagal (${response.status}).`);

          const payload = await response.json();
          if (sequence !== requestSequence || controller.signal.aborted) return;
          if (!Array.isArray(payload.data)) throw new Error('Respons pencarian peserta tidak valid.');
          renderParticipants(payload.data);
        } catch (error) {
          if (error.name === 'AbortError') return;
          showMessage(error.message || 'Pencarian peserta gagal. Silakan coba lagi.');
        }
      }, 250);
    });

    selectAllButton.addEventListener('click', () => {
      if (selectedCount() === totalCount) {
        selectAll = false;
        selectedIds.clear();
        selectedOrder = [];
        excludedIds.clear();
      } else {
        selectAll = true;
        selectedIds.clear();
        selectedOrder = [];
        excludedIds.clear();
      }
      updateSelection();
    });

    selectedMore.addEventListener('click', () => {
      selectedDisplayLimit += 20;
      loadSelectedParticipants();
    });

    const modal = picker.closest('.modal');
    if (modal) {
      modal.addEventListener('show.bs.modal', loadSelectedParticipants);
      const modalTrigger = document.querySelector(`[data-bs-target="#${modal.id}"]`);
      modalTrigger?.addEventListener('click', loadSelectedParticipants);
    } else {
      loadSelectedParticipants();
    }

    form.addEventListener('submit', (event) => {
      if (selectedCount() < 1) {
        event.preventDefault();
        searchInput.setCustomValidity('Pilih setidaknya satu peserta penerima.');
        searchInput.reportValidity();
      }
    });

    updateSelection();
  });
});
</script>
@endsection