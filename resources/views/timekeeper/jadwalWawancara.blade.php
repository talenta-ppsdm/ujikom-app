@extends('layouts.mainLayout')

@section('title', 'Jadwal Pendampingan Wawancara Timekeeper | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
        <h1 class="page-title">Jadwal Pendampingan Wawancara Timekeeper</h1>
        <p class="page-subtitle">Ringkasan data jadwal pendampingan wawancara timekeeper</p>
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
<div class="table-card-custom">
  <div class="table-responsive">
    <table id="dataTable" 
        class="table-custom w-100" 
        data-datatable data-datatable-page-length="10" 
        data-datatable-actions="5">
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
        @foreach($jadwalWawancara as $w)
        @php
          $statusBadgeClass = match(strtolower(trim((string) $w->status))) {
              'terjadwal'   => 'ui-badge-info',
              'selesai'        => 'ui-badge-success',
              'menunggu hasil' => 'ui-badge-secondary',
              default => 'ui-badge-secondary',
          };
        @endphp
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
          <td class="text-center">
            <span class="badge-table {{ $statusBadgeClass }}">
              {{ ucwords($w->status ?? 'Terjadwal') }}
            </span>
          </td>
          <td>
            <div class="d-flex justify-content-center gap-1">
                <div class="d-flex justify-content-center gap-1">
                  <a href="{{ route('timekeeper.jadwal-wawancara.edit', Crypt::encrypt($w->id)) }}" class="table-btn-action" title="Detail Jadwal Wawancara"><i class="bi bi-eye"></i></a>
                </div>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection