@extends('layouts.mainLayout')

@section('title', 'Dashboard Timekeeper | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Timekeeper</h1>
        <p class="page-subtitle">Ringkasan pengelolaan Uji Kompetensi JF Penata Kelola Perumahan</p>
    </div>
</div>
@endsection

@section('content')
<div class="col-12">
    <div class="timekeeper-dashboard-stats">
        @foreach ($stats as $stat)
            <article class="card dashboard-stat-card">
                <div class="dashboard-stat-content">
                    <div>
                        <h2 class="dashboard-stat-value">{{ number_format($stat['value'], 0, ',', '.') }}</h2>
                        <p class="dashboard-stat-label">{{ $stat['label'] }}</p>
                    </div>
                    <span class="dashboard-stat-icon" aria-hidden="true">
                        <i class="bi {{ $stat['icon'] }}"></i>
                    </span>
                </div>
                <a class="dashboard-stat-link" href="{{ $stat['link'] }}">
                    <span>{{ $stat['link_label'] }}</span>
                    <span class="dashboard-stat-arrow" aria-hidden="true">
                        <i class="bi bi-arrow-right"></i>
                    </span>
                </a>
            </article>
        @endforeach
    </div>
</div>

@php
    $todaySchedule = $todaySchedule ?? collect();
@endphp

<div class="col-12">
    <section class="examiner-today-card timekeeper-today-card" aria-labelledby="examiner-today-title">
        <header class="examiner-today-header">
            <h2 id="examiner-today-title">Jadwal Hari Ini</h2>
            <p>Sesi ujian yang berlangsung hari ini</p>
        </header>

        <div class="timekeeper-schedule-filter" role="search" aria-label="Filter jadwal hari ini">
            <div class="timekeeper-schedule-filter-controls">
                <div class="timekeeper-schedule-filter-field">
                    <!-- <label for="timekeeper-schedule-name">Cari Nama Peserta</label> -->
                    <div class="timekeeper-schedule-search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input
                            id="timekeeper-schedule-name"
                            type="search"
                            placeholder="Ketik nama peserta..."
                            autocomplete="off"
                        >
                    </div>
                </div>
                <button class="timekeeper-schedule-reset" type="button" id="timekeeper-schedule-reset">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    Reset Filter
                </button>
            </div>
        </div>

        <div class="examiner-today-body">
            @forelse ($todaySchedule as $jadwal)
                @php
                    $scheduleDate = \Carbon\Carbon::parse($jadwal->tanggal);
                    $isOnline = strtolower(trim((string) $jadwal->metode)) === 'online';
                    $onlineRoomUrl = trim((string) $jadwal->lokasi_link);
                    $isValidOnlineRoomUrl = filter_var($onlineRoomUrl, FILTER_VALIDATE_URL)
                        && in_array(strtolower(parse_url($onlineRoomUrl, PHP_URL_SCHEME)), ['http', 'https'], true);

                    $statusBadgeClass = match(strtolower(trim((string) $jadwal->status))) {
                        'terjadwal'   => 'ui-badge-info',
                        'selesai'        => 'ui-badge-success',
                        'menunggu hasil' => 'ui-badge-secondary',
                        default => 'ui-badge-secondary',
                    };
                @endphp

                <article
                    class="timekeeper-schedule-entry examiner-schedule-item"
                    data-schedule-name="{{ $jadwal->peserta->nama ?? '' }}"
                    data-schedule-url="{{ route('penguji.jadwal-wawancara.edit', Crypt::encrypt($jadwal->id)) }}"
                >
                    <div class="examiner-schedule-date" aria-label="{{ $scheduleDate->translatedFormat('d F Y') }}">
                        <span>{{ $scheduleDate->format('j') }}</span>
                        <span>{{ strtoupper($scheduleDate->translatedFormat('M')) }}</span>
                    </div>

                    <div class="examiner-schedule-info">
                        <div class="examiner-schedule-heading">
                            <div>
                                <h3>
                                    <a href="{{ route('penguji.jadwal-wawancara.edit', Crypt::encrypt($jadwal->id)) }}">
                                        {{ $jadwal->peserta->nama ?? 'Nama peserta belum tersedia' }}
                                    </a>
                                </h3>
                                <p class="examiner-schedule-subtitle">
                                    {{ $jadwal->peserta->jabatan ?? 'Jabatan peserta belum tersedia' }}
                                </p>
                            </div>
                            <span class="examiner-schedule-status {{ $statusBadgeClass }}">
                                {{ ucwords($jadwal->status ?? 'Terjadwal') }}
                            </span>
                        </div>

                        <div class="examiner-schedule-meta">
                            <span>
                                <i class="bi bi-clock" aria-hidden="true"></i>
                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                – {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                            </span>
                            <span class="examiner-schedule-method {{ $isOnline ? 'is-online' : '' }}">
                                <i class="bi {{ $isOnline ? 'bi-camera-video' : 'bi-geo-alt' }}" aria-hidden="true"></i>
                                {{ $isOnline ? 'Online' : 'Tatap Muka' }}
                            </span>
                        </div>

                        <div class="examiner-schedule-location">
                            <i class="bi bi-geo-alt" aria-hidden="true"></i>
                            @if ($isOnline)
                                @if ($isValidOnlineRoomUrl)
                                    <a href="{{ $onlineRoomUrl }}" target="_blank" rel="noopener noreferrer">Link online room</a>
                                @else
                                    <span>Link online room belum tersedia.</span>
                                @endif
                            @else
                                <span>{{ $jadwal->lokasi_link ?: 'Lokasi belum ditentukan' }}</span>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="examiner-empty-schedule">
                    <i class="bi bi-calendar-x" aria-hidden="true"></i>
                    <h2>Tidak ada jadwal ujian hari ini.</h2>
                    <p>Jadwal ditambahkan oleh admin.</p>
                </div>
            @endforelse
            <div class="examiner-empty-schedule timekeeper-schedule-no-results" hidden aria-live="polite">
                <i class="bi bi-search" aria-hidden="true"></i>
                <h2>Nama peserta tidak ditemukan.</h2>
                <p>Coba gunakan kata kunci nama yang lain.</p>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('timekeeper-schedule-name');
        const resetButton = document.getElementById('timekeeper-schedule-reset');
        const scheduleEntries = Array.from(document.querySelectorAll('.timekeeper-schedule-entry'));
        const noResults = document.querySelector('.timekeeper-schedule-no-results');

        const openSchedule = function (entry) {
            window.location.href = entry.dataset.scheduleUrl;
        };

        const filterSchedules = function () {
            const query = searchInput.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            scheduleEntries.forEach(function (entry) {
                const name = (entry.dataset.scheduleName || '').toLocaleLowerCase();
                const isVisible = name.includes(query);
                entry.hidden = !isVisible;

                if (isVisible) {
                    visibleCount += 1;
                }
            });

            noResults.hidden = scheduleEntries.length === 0 || visibleCount > 0;
        };

        searchInput.addEventListener('input', filterSchedules);
        scheduleEntries.forEach(function (entry) {
            entry.addEventListener('click', function (event) {
                if (!event.target.closest('a')) {
                    openSchedule(entry);
                }
            });
        });

        resetButton.addEventListener('click', function () {
            searchInput.value = '';
            filterSchedules();
            searchInput.focus();
        });
    });
</script>
@endsection