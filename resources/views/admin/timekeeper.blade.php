@extends('layouts.mainLayout')

@section('title', 'Jadwal Ujian | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
      <h1 class="page-title">Data Timekeeper</h1>
      <p class="page-subtitle">Kelola data panitia yang berperan sebagai timekeeper</p>
    </div>
    <button class="btn-custom btn-custom-primary" type="button" data-bs-toggle="modal" data-bs-target="#tambahTimekeeperModal">
      <i class="bi bi-plus-lg me-1"></i>Tambah
    </button>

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
<div class="table-card-custom">
  <div class="table-responsive">
    <table id="dataTable" class="table-custom w-100" data-datatable data-datatable-page-length="10">
      <thead>
        <tr>
          <th class="text-center">No</th>
          <th class="text-center">Nama</th>
          <th class="text-center">Unit & Instansi</th>
          <th class="text-center">Email/Kontak</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; ?>
        @foreach($timekeeper as $tk)
        <td class="text-center">{{ $no++ }}</td>
        <td>
          <div class="table-user-cell">
            <div>
              <div><b>{{ $tk->nama }}</b></div>
              <div>{{ $tk->nip }}</div>
            </div>
          </div>
        </td>
        <td>
          <div>
            <div>{{ $tk->unit }}</div>
            <div>{{ $tk->instansi }}</div>
          </div>
        </td>
        <td>
          <div>
            <div>{{ $tk->email }}</div>
            <div>{{ $tk->telepon }}</div>
          </div>
        </td>
        <td>
          <div class="d-flex justify-content-center gap-1">
            <button class="table-btn-action" title="Edit row" type="button" data-bs-toggle="modal" data-bs-target="#editTimekeeperModal-{{ $tk->id }}"><i class="bi bi-pencil"></i></button>

            <form action="{{ route('admin.timekeeper.destroy', Crypt::encrypt($tk->id)) }}" method="POST" style="display: inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="table-btn-action delete" title="Delete row" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></button>
            </form>
          </div>
        </td>

        <!-- Modal Edit Timekeeper -->
        <div class="modal fade modal-standard" id="editTimekeeperModal-{{ $tk->id }}" tabindex="-1" aria-labelledby="editTimekeeperModalLabel-{{ $tk->id }}" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-white">
              <div class="modal-header px-6 py-4 ">
                <h2 class="modal-title fs-5" id="editTimekeeperModal-{{ $tk->id }}">Edit Data Timekeeper</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <form action="{{ route('admin.timekeeper.update', Crypt::encrypt($tk->id)) }}" method="POST">
                @csrf 
                @method('PUT')
                
                <div class="modal-body">
                  <div class="row g-3">
                    <!-- Nama -->
                    <div class="col-md-6">
                      <label for="nama" class="form-label">Nama*</label>
                      <input type="text" class="form-control form-control-custom" id="nama" name="nama" value="{{ $tk->nama }}" required>
                    </div>

                    <!-- NIP -->
                    <div class="col-md-6">
                      <label for="nip" class="form-label">NIP*</label>
                      <input type="text" class="form-control form-control-custom" id="nip" name="nip" value="{{ $tk->nip }}" required>
                    </div>

                    <!-- Unit Kerja -->
                    <div class="col-md-6">
                      <label for="unit" class="form-label">Unit Kerja*</label>
                      <input type="text" class="form-control form-control-custom" id="unit" name="unit" value="{{ $tk->unit }}" required>
                    </div>

                    <!-- Instansi -->
                    <div class="col-md-6">
                      <label for="instansi" class="form-label">Instansi*</label>
                      <input type="text" class="form-control form-control-custom" id="instansi" name="instansi" value="{{ $tk->instansi }}" required>
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="col-md-6">
                      <label for="telepon" class="form-label">Nomor Telepon*</label>
                      <input type="telepon" class="form-control" id="telepon" name="telepon" value="{{ $tk->telepon }}" maxlength="15" required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                      <label for="email" class="form-label">Email*</label>
                      <input type="email" class="form-control" id="email" name="email" value="{{ $tk->email }}" maxlength="15" required>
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
        <!-- END Modal Edit Timekeeper -->
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

<!-- Modal Tambah Timekeeper -->
<div class="modal fade modal-standard" id="tambahTimekeeperModal" tabindex="-1" aria-labelledby="tambahTimekeeperModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-white">
      <div class="modal-header px-6 py-4 ">
        <h2 class="modal-title fs-5" id="tambahTimekeeperModalLabel">Tambah Timekeeper</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="{{ route('admin.timekeeper.store') }}" method="POST">
        @csrf 
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="nama" class="form-label">Nama Lengkap & Gelar*</label>
              <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Saskia Fideline, S.Kom" required>
            </div>

            <div class="col-md-6">
              <label for="nip" class="form-label">NIP (Nomor Induk Pegawai) *</label>
              <input type="text" class="form-control" id="nip" name="nip" placeholder="18 digit NIP..." maxlength="20" required>
            </div>

            <div class="col-md-6">
              <label for="unit" class="form-label">Unit Kerja*</label>
              <input type="text" class="form-control" id="unit" name="unit" placeholder="Contoh: Pusat Pengembangan Sumber Daya Manusia" required>
            </div>

            <div class="col-md-6">
              <label for="instansi" class="form-label">Instansi*</label>
              <input type="text" class="form-control" id="instansi" name="instansi" placeholder="Contoh: Kementerian Perumahan dan Kawasan Permukiman" required>
            </div>

            <div class="col-md-6">
              <label for="telepon" class="form-label">Nomor Telepon*</label>
              <input type="tel" class="form-control" id="telepon" name="telepon" placeholder="Contoh: 081xxxxxxxxx" maxlength="15" required>
            </div>

            <div class="col-md-6">
              <label for="email" class="form-label">Email*</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: peserta@email.com" required>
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
<!-- END Modal Tambah Timekeeper -->