@extends('layouts.mainLayout')

@section('title', 'Detail Hasil Wawancara | Sistem Uji Kompetensi')

@section('hero')
<div class="page-header">
    <div>
        <a href="{{ route('penguji.jadwal-wawancara.index') }}" >
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
        </a>
      <h1 class="page-title">Detail Hasil Wawancara</h1>
      <p class="page-subtitle">Selesaikan penilaian setiap aspek untuk menampilkan kesimpulan wawancara otomatis.</p>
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
<div class="col-12">
    <!-- DATA PESERTA -->
    <section class="ui-card mb-4" aria-label="Data peserta">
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
            <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-building text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Instansi</div>
                <div class="fw-semibold">{{ ucwords($peserta->instansi) }}</div>
            </div>
            </div>
            <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-building text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Unit Kerja</div>
                <div class="fw-semibold">{{ ucwords($peserta->unit) }}</div>
            </div>
            </div>
            <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-envelope text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Email</div>
                <div class="fw-semibold">{{ ucwords($peserta->email) }}</div>
            </div>
            </div>
            <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-hash text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Jenis Uji Kompetensi</div>
                <div class="fw-semibold">{{ucwords($pemberkasan->tujuan_ujian)}}</div> 
            </div>
            </div>
        </div>

        <div class="col">
            <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-person text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Jabatan</div>
                <div class="fw-semibold">{{ ucwords($peserta->jabatan) }} · {{ ucwords($peserta->golongan) }}</div>
            </div>
            </div>
            <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-telephone text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">No. Telepon</div>
                <div class="fw-semibold">{{ $peserta->telepon }}</div>
            </div>
            </div>
            <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-calendar3 text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Tanggal Daftar</div>
                <div class="fw-semibold">{{ \Carbon\Carbon::parse($pemberkasan->tanggal_daftar)->translatedFormat('d F Y') }}</div>
            </div>
            </div>
            <div class="d-flex gap-2 py-3 border-bottom">
            <i class="bi bi-hash text-muted" aria-hidden="true"></i>
            <div>
                <div class="small text-muted">Nama Periode</div>
                <div class="fw-semibold">Gelombang {{$jadwalUjian->gelombang}} Tahun {{$jadwalUjian->tahun}}</div>
            </div>
            </div>
        </div>
        </div>
    </section>

    <!-- LEMBAR PENILAIAN -->
    <section class="ui-card mb-4 interview-assessment" aria-labelledby="assessment-title">
        <div class="interview-assessment-heading">
            <div>
                <h2 class="mb-1" id="assessment-title">Lembar Penilaian</h2>
                <p class="small text-muted mb-0">Pilih aspek kompetensi untuk mulai memberikan penilaian.</p>
            </div>
        </div>

        <div class="interview-assessment-section">
            <h3 class="interview-section-title">Pilih Aspek Kompetensi</h3>
            <p class="interview-section-help">Aspek penilaian sesuai formulir resmi.</p>
            <div class="competency-aspect-list" role="group" aria-label="Pilih aspek kompetensi">
                @foreach ($aspekKompetensi as $index => $kompetensi)
                    <button
                        type="button"
                        class="competency-aspect-option {{ $index === $aspekTerpilih ? 'is-selected' : '' }}"
                        data-aspect-index="{{ $index }}"
                        aria-pressed="{{ $index === $aspekTerpilih ? 'true' : 'false' }}"
                    >
                        <span class="competency-option-number">{{ $index + 1 }}</span>
                        <span class="competency-option-copy">
                            <span class="competency-option-name">{{ ucwords($kompetensi['nama']) }}</span>
                        </span>
                        <i class="bi bi-chevron-right competency-option-arrow" aria-hidden="true"></i>
                    </button>
                @endforeach
            </div>
        </div>

        @if ($aspekKompetensi->isNotEmpty())
        <div class="selected-competency-summary" aria-live="polite">
            <span class="badge-table primary" id="selected-aspect-badge">ASPEK {{ str_pad($aspekTerpilih + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <h3 id="selected-aspect-name">{{ ucwords($aspekKompetensi[$aspekTerpilih]['nama']) }}</h3>
            <p id="selected-aspect-description">{{ ucfirst($aspekKompetensi[$aspekTerpilih]['uraian']) }}</p>
        </div>

        <section class="interview-assessment-section" aria-labelledby="competency-level-title">
            <h3 class="interview-section-title" id="competency-level-title">A. Uraian Level Kompetensi</h3>
            <p class="interview-section-help">Pilih satu level yang sesuai dengan hasil penilaian penguji.</p>
            <div class="competency-level-list" id="competency-level-list">
                @foreach ($aspekKompetensi[$aspekTerpilih]['levels'] as $uraianLevel)
                    <button
                        type="button"
                        class="competency-level-option {{ (int) $uraianLevel['level'] === ($savedAssessments[$aspekKompetensi[$aspekTerpilih]['id']]['level'] ?? $levelTerpilih) ? 'is-selected' : '' }}"
                        data-level="{{ $uraianLevel['level'] }}"
                        aria-pressed="{{ (int) $uraianLevel['level'] === ($savedAssessments[$aspekKompetensi[$aspekTerpilih]['id']]['level'] ?? $levelTerpilih) ? 'true' : 'false' }}"
                    >
                        <span class="competency-option-number">{{ $uraianLevel['level'] }}</span>
                        <span class="competency-level-copy">
                            <span class="competency-level-name">Level {{ $uraianLevel['level'] }}</span>
                            <span class="competency-level-description">{{ ucfirst($uraianLevel['uraian']) }}</span>
                        </span>
                        <span class="competency-level-selected-label">Dipilih</span>
                    </button>
                @endforeach
            </div>
        </section>

        <section class="interview-assessment-section" aria-labelledby="competency-evidence-title">
            <h3 class="interview-section-title" id="competency-evidence-title">B. Uraian Evidence Kompetensi Teknis</h3>
            <p class="interview-section-help">Tuliskan detail hasil wawancara yang mendukung penilaian kompetensi teknis.</p>
            <label class="visually-hidden" for="competency-evidence">Uraian evidence kompetensi teknis peserta</label>
            <textarea
                class="form-control-custom competency-evidence"
                id="competency-evidence"
                name="evidence"
                rows="4"
                placeholder="Masukkan uraian evidence kompetensi teknis peserta..."
            >{{ $savedAssessments[$aspekKompetensi[$aspekTerpilih]['id']]['evidence'] ?? '' }}</textarea>
        </section>

        <nav class="competency-aspect-navigation" aria-label="Navigasi aspek kompetensi">
            <button
                type="button"
                class="btn-custom btn-custom-outline-primary btn-custom-sm"
                data-aspect-step="-1"
                {{ $aspekTerpilih === 0 ? 'disabled' : '' }}
            >
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Sebelumnya
            </button>
            <span class="competency-aspect-counter" id="selected-aspect-counter" aria-live="polite">
                Aspek {{ $aspekTerpilih + 1 }} dari {{ count($aspekKompetensi) }}
            </span>
            <button
                type="button"
                class="btn-custom btn-custom-outline-primary btn-custom-sm"
                data-aspect-step="1"
                {{ $aspekTerpilih === count($aspekKompetensi) - 1 ? 'disabled' : '' }}
            >
                Selanjutnya
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </button>
        </nav>

        <div class="interview-assessment-actions">
            <form id="assessment-form" action="{{ route('penguji.jadwal-wawancara.assessment.store', Crypt::encrypt($jadwalWawancara->id)) }}">
                @csrf
            </form>
            <button type="button" class="btn-custom btn-custom-primary" id="save-assessment">
                <i class="bi bi-floppy" aria-hidden="true"></i>
                Simpan Penilaian Aspek Ini
            </button>
            <p class="small text-muted mb-0" id="assessment-save-status" role="status" aria-live="polite">
                Pilih level dan isi evidence sebelum menyimpan.
            </p>
        </div>
        @else
            <p class="interview-section-help">Data kompetensi teknis belum tersedia.</p>
        @endif
    </section>

    <section class="ui-card interview-assessment interview-conclusion-card mb-4" aria-labelledby="interview-conclusion-title">
        <div class="interview-assessment-heading">
            <div>
                <h2 class="mb-1" id="interview-conclusion-title">Kesimpulan Wawancara</h2>
                <p class="small text-muted mb-0">Hasil ditentukan otomatis dari jenjang tujuan dan nilai seluruh aspek kompetensi.</p>
            </div>
        </div>

        <div
            class="interview-conclusion-status {{ $kesimpulan === 'Lulus' ? 'is-passed' : ($kesimpulan === 'Tidak Lulus' ? 'is-failed' : 'is-pending') }}"
            id="assessment-conclusion-status"
            role="status"
            aria-live="polite"
        >
            <span class="interview-conclusion-status-icon" aria-hidden="true">
                <i class="bi {{ $kesimpulan === 'Lulus' ? 'bi-check-lg' : ($kesimpulan === 'Tidak Lulus' ? 'bi-x-lg' : 'bi-hourglass-split') }}" id="assessment-conclusion-icon"></i>
            </span>
            <div class="interview-conclusion-status-copy">
                <span class="interview-conclusion-eyebrow">Hasil wawancara</span>
                <strong class="interview-conclusion-result" id="assessment-conclusion-result">
                    {{ $kesimpulan ?? ($targetLevel === null ? 'Belum dapat ditentukan' : 'Menunggu penilaian') }}
                </strong>
                <p class="interview-conclusion-description" id="assessment-conclusion-description">
                @if ($targetLevel === null)
                    Jenjang tujuan tidak dikenali. Periksa data pemberkasan peserta.
                @elseif (!$allAssessmentsSaved)
                    {{ $savedAssessmentsCount }} dari {{ $aspekKompetensi->count() }} aspek tersimpan. Hasil akan ditentukan setelah seluruh aspek dinilai.
                @else
                    {{ $qualifiedAspectCount }} dari {{ $aspekKompetensi->count() }} aspek mencapai minimal level {{ $targetLevel }} untuk {{ $targetJenjangLabel }}. Peserta lulus jika minimal {{ \App\Enums\JenjangJabatanEnum::MINIMUM_QUALIFIED_ASPECTS }} aspek memenuhi level.
                @endif
                </p>
            </div>
        </div>

        <form
            id="result-details-form"
            action="{{ route('penguji.jadwal-wawancara.result-details.store', Crypt::encrypt($jadwalWawancara->id)) }}"
        >
            @csrf
            <fieldset id="result-details-fields" class="border-0 p-0 m-0" @disabled(!$allAssessmentsSaved)>
                <div class="interview-assessment-section">
                    <label class="interview-section-title" for="conclusion-notes">
                        Keterangan kesimpulan <span class="text-danger">*</span>
                    </label>
                    <p class="interview-section-help">Jelaskan alasan atau pertimbangan atas hasil wawancara peserta.</p>
                    <textarea
                        class="form-control-custom"
                        id="conclusion-notes"
                        name="keterangan"
                        rows="3"
                        maxlength="255"
                        required
                        placeholder="Tuliskan alasan kesimpulan lulus atau tidak lulus..."
                    >{{ $keterangan }}</textarea>
                </div>

                <div class="interview-assessment-section">
                    <label class="interview-section-title" for="development-suggestions">
                        Saran pengembangan kompetensi <span class="text-muted fw-normal">(opsional)</span>
                    </label>
                    <p class="interview-section-help">Pengisian saran tidak memengaruhi hasil kelulusan peserta.</p>
                    <textarea
                        class="form-control-custom competency-evidence"
                        id="development-suggestions"
                        name="saran_pengembangan"
                        rows="4"
                        maxlength="10000"
                        placeholder="Tuliskan saran pengembangan kompetensi jika diperlukan..."
                    >{{ $saranPengembangan }}</textarea>
                </div>

                <div class="interview-assessment-actions">
                    <button type="submit" class="btn-custom btn-custom-primary" id="save-result-details">
                        <i class="bi bi-floppy" aria-hidden="true"></i>
                        Simpan Keterangan &amp; Saran
                    </button>
                    <p class="small text-muted mb-0" id="result-details-save-status" role="status" aria-live="polite">
                        @if (filled($keterangan))
                            Keterangan hasil wawancara tersimpan sebelumnya.
                        @else
                            Keterangan hasil wawancara wajib diisi.
                        @endif
                    </p>
                </div>
            </fieldset>
        </form>
    </section>

    <details id="assessment-server-response" class="mb-4" hidden>
        <summary>Respons server (HTML/debug)</summary>
        <iframe
            id="assessment-server-response-frame"
            title="Respons HTML dari server"
            sandbox
            class="w-100 border rounded mt-2"
            style="height: 60vh; min-height: 24rem;"
        ></iframe>
    </details>
</div>
@endsection

@section('scripts')
<script>
    (() => {
        const aspects = @json($aspekKompetensi);
        if (!Array.isArray(aspects) || aspects.length === 0) return;

        const ucfirst = (value) => value ? value.charAt(0).toUpperCase() + value.slice(1) : '';
        const ucwords = (value) => value.replace(/(^|\s)(\S)/g, (_, separator, character) =>
            separator + character.toUpperCase()
        );
        const aspectOptions = document.querySelectorAll('[data-aspect-index]');
        const levelList = document.getElementById('competency-level-list');
        const evidence = document.getElementById('competency-evidence');
        const saveStatus = document.getElementById('assessment-save-status');
        const responseViewer = document.getElementById('assessment-server-response');
        const responseFrame = document.getElementById('assessment-server-response-frame');
        const conclusionStatus = document.getElementById('assessment-conclusion-status');
        const conclusionIcon = document.getElementById('assessment-conclusion-icon');
        const conclusionResult = document.getElementById('assessment-conclusion-result');
        const conclusionDescription = document.getElementById('assessment-conclusion-description');
        const resultDetailsFields = document.getElementById('result-details-fields');
        const resultDetailsForm = document.getElementById('result-details-form');
        const resultDetailsStatus = document.getElementById('result-details-save-status');
        const conclusionNotes = document.getElementById('conclusion-notes');
        if (
            !levelList || !evidence || !saveStatus || !responseViewer || !responseFrame
            || !conclusionStatus || !conclusionIcon || !conclusionResult || !conclusionDescription || !resultDetailsFields
            || !resultDetailsForm || !resultDetailsStatus || !conclusionNotes
        ) return;

        const savedAssessments = @json($savedAssessments);
        const targetLevel = @json($targetLevel);
        const targetJenjangLabel = @json($targetJenjangLabel);
        const minimumQualifiedAspects = @json(\App\Enums\JenjangJabatanEnum::MINIMUM_QUALIFIED_ASPECTS);
        const savedAssessmentIds = new Set(
            aspects
                .filter((aspect) => savedAssessments[aspect.id])
                .map((aspect) => Number(aspect.id))
        );
        const selectedLevels = aspects.map((aspect) =>
            savedAssessments[aspect.id] ? Number(savedAssessments[aspect.id].level) : null
        );
        const evidenceByAspect = aspects.map((aspect) =>
            savedAssessments[aspect.id] ? savedAssessments[aspect.id].evidence : ''
        );
        let selectedAspectIndex = {{ $aspekTerpilih }};

        const updateConclusionAvailability = (serverAssessment = null) => {
            const completedCount = serverAssessment?.saved_count ?? savedAssessmentIds.size;
            const allSaved = serverAssessment?.all_saved ?? completedCount === aspects.length;
            resultDetailsFields.disabled = !allSaved;

            const setConclusion = (state, result, description) => {
                const icons = {
                    pending: 'bi-hourglass-split',
                    passed: 'bi-check-lg',
                    failed: 'bi-x-lg',
                };
                conclusionStatus.classList.remove('is-pending', 'is-passed', 'is-failed');
                conclusionStatus.classList.add(`is-${state}`);
                conclusionIcon.className = `bi ${icons[state]}`;
                conclusionResult.textContent = result;
                conclusionDescription.textContent = description;
            };

            if (targetLevel === null) {
                setConclusion('pending', 'Belum dapat ditentukan', 'Jenjang tujuan tidak dikenali. Periksa data pemberkasan peserta.');
                return;
            }

            const qualifiedAspectCount = serverAssessment?.qualified_aspect_count
                ?? aspects.reduce((count, aspect, index) => {
                    const isSaved = savedAssessmentIds.has(Number(aspect.id));
                    const meetsTarget = selectedLevels[index] >= targetLevel;
                    return count + (isSaved && meetsTarget ? 1 : 0);
                }, 0);
            const totalAspects = serverAssessment?.total_aspects ?? aspects.length;

            if (!allSaved) {
                setConclusion(
                    'pending',
                    'Menunggu penilaian',
                    `${completedCount} dari ${totalAspects} aspek tersimpan; ${qualifiedAspectCount} aspek mencapai minimal level ${targetLevel} untuk ${targetJenjangLabel}. Hasil final muncul setelah seluruh aspek dinilai.`
                );
                return;
            }

            const result = serverAssessment?.conclusion
                ?? (qualifiedAspectCount >= minimumQualifiedAspects ? 'Lulus' : 'Tidak Lulus');
            const state = result === 'Lulus' ? 'passed' : 'failed';
            setConclusion(
                state,
                result,
                `${qualifiedAspectCount} dari ${totalAspects} aspek mencapai minimal level ${targetLevel} untuk ${targetJenjangLabel}. Minimal ${minimumQualifiedAspects} aspek harus memenuhi level.`
            );
        };

        const showResponse = async (response, statusElement) => {
            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                return response.json();
            }

            const responseBody = await response.text();
            if (!responseBody.trim()) {
                throw new Error(`Server mengirim respons kosong (HTTP ${response.status}).`);
            }

            responseFrame.srcdoc = responseBody;
            responseViewer.hidden = false;
            responseViewer.open = true;
            statusElement.textContent =
                `Server mengirim respons HTML (HTTP ${response.status}). Output ditampilkan di bawah untuk debugging.`;
            return null;
        };

        const markCurrentAssessmentUnsaved = () => {
            savedAssessmentIds.delete(Number(aspects[selectedAspectIndex].id));
            updateConclusionAvailability();
        };

        updateConclusionAvailability();

        const renderLevels = () => {
            const selectedLevel = selectedLevels[selectedAspectIndex];
            levelList.textContent = '';

            aspects[selectedAspectIndex].levels.forEach((item) => {
                const level = Number(item.level);
                const option = document.createElement('button');
                option.type = 'button';
                option.className = `competency-level-option${level === selectedLevel ? ' is-selected' : ''}`;
                option.dataset.level = level;
                option.setAttribute('aria-pressed', String(level === selectedLevel));

                const number = document.createElement('span');
                number.className = 'competency-option-number';
                number.textContent = level;

                const copy = document.createElement('span');
                copy.className = 'competency-level-copy';

                const name = document.createElement('span');
                name.className = 'competency-level-name';
                name.textContent = `Level ${level}`;

                const detail = document.createElement('span');
                detail.className = 'competency-level-description';
                detail.textContent = ucfirst(item.uraian);
                copy.append(name, detail);

                const selectedLabel = document.createElement('span');
                selectedLabel.className = 'competency-level-selected-label';
                selectedLabel.textContent = 'Dipilih';

                option.append(number, copy, selectedLabel);
                levelList.append(option);
            });

        };

        const selectAspect = (index) => {
            evidenceByAspect[selectedAspectIndex] = evidence.value;
            selectedAspectIndex = index;
            const aspect = aspects[index];

            aspectOptions.forEach((option) => {
                const isSelected = Number(option.dataset.aspectIndex) === index;
                option.classList.toggle('is-selected', isSelected);
                option.setAttribute('aria-pressed', String(isSelected));
            });

            document.getElementById('selected-aspect-badge').textContent =
                `ASPEK ${String(index + 1).padStart(2, '0')}`;
            document.getElementById('selected-aspect-name').textContent = ucwords(aspect.nama);
            document.getElementById('selected-aspect-description').textContent = ucfirst(aspect.uraian);
            document.getElementById('selected-aspect-counter').textContent =
                `Aspek ${index + 1} dari ${aspects.length}`;
            document.querySelector('[data-aspect-step="-1"]').disabled = index === 0;
            document.querySelector('[data-aspect-step="1"]').disabled = index === aspects.length - 1;
            evidence.value = evidenceByAspect[index];
            saveStatus.textContent = 'Isi evidence sebelum menyimpan penilaian.';
            renderLevels();
        };

        aspectOptions.forEach((option) => {
            option.addEventListener('click', () => selectAspect(Number(option.dataset.aspectIndex)));
        });

        document.querySelectorAll('[data-aspect-step]').forEach((button) => {
            button.addEventListener('click', () => {
                const nextIndex = selectedAspectIndex + Number(button.dataset.aspectStep);
                if (nextIndex >= 0 && nextIndex < aspects.length) {
                    selectAspect(nextIndex);
                }
            });
        });

        levelList.addEventListener('click', (event) => {
            const option = event.target instanceof Element
                ? event.target.closest('[data-level]')
                : null;
            if (!option) return;

            selectedLevels[selectedAspectIndex] = Number(option.dataset.level);
            markCurrentAssessmentUnsaved();
            saveStatus.textContent = 'Penilaian berubah. Simpan untuk mengonfirmasi pilihan.';
            renderLevels();
        });

        evidence.addEventListener('input', () => {
            evidenceByAspect[selectedAspectIndex] = evidence.value;
            markCurrentAssessmentUnsaved();
            saveStatus.textContent = 'Evidence berubah. Simpan untuk mengonfirmasi penilaian.';
        });

        document.getElementById('save-assessment').addEventListener('click', () => {
            const level = selectedLevels[selectedAspectIndex];
            const evidenceText = evidence.value.trim();
            const assessmentIndex = selectedAspectIndex;
            const aspectId = Number(aspects[assessmentIndex].id);
            if (level === null) {
                saveStatus.textContent = 'Pilih level kompetensi sebelum menyimpan.';
                return;
            }
            if (!evidenceText) {
                saveStatus.textContent = 'Isi evidence sebelum menyimpan penilaian.';
                evidence.focus();
                return;
            }

            const button = document.getElementById('save-assessment');
            const token = document.querySelector('#assessment-form input[name="_token"]').value;
            button.disabled = true;
            saveStatus.textContent = 'Menyimpan penilaian...';
            responseViewer.hidden = true;
            responseViewer.open = false;
            responseFrame.srcdoc = '';

            fetch(document.getElementById('assessment-form').action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({
                    kompetensi_teknis_id: aspectId,
                    level,
                    uraian_evidence: evidenceText,
                }),
            })
                .then(async (response) => {
                    const result = await showResponse(response, saveStatus);
                    if (!result) return;
                    if (!response.ok) {
                        throw new Error(result.message || 'Penilaian gagal disimpan.');
                    }
                    if (!result.assessment) {
                        throw new Error('Respons penyimpanan tidak menyertakan hasil penilaian terbaru.');
                    }

                    if (
                        selectedLevels[assessmentIndex] === level
                        && evidenceByAspect[assessmentIndex].trim() === evidenceText
                    ) {
                        savedAssessmentIds.add(aspectId);
                    }
                    updateConclusionAvailability(result.assessment);
                    conclusionNotes.value = '';
                    resultDetailsStatus.textContent = 'Penilaian tersimpan. Keterangan hasil wajib diisi kembali.';
                    saveStatus.textContent = result.message;
                })
                .catch((error) => {
                    saveStatus.textContent = error.message || 'Terjadi kesalahan saat menyimpan penilaian.';
                })
                .finally(() => {
                    button.disabled = false;
                });
        });

        resultDetailsForm.addEventListener('submit', (event) => {
            event.preventDefault();
            if (savedAssessmentIds.size !== aspects.length) {
                updateConclusionAvailability();
                return;
            }

            const button = document.getElementById('save-result-details');
            const token = resultDetailsForm.querySelector('input[name="_token"]').value;
            button.disabled = true;
            resultDetailsStatus.textContent = 'Menyimpan keterangan hasil wawancara...';
            responseViewer.hidden = true;
            responseViewer.open = false;
            responseFrame.srcdoc = '';

            fetch(resultDetailsForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({
                    keterangan: conclusionNotes.value.trim(),
                    saran_pengembangan: document.getElementById('development-suggestions').value.trim(),
                }),
            })
                .then(async (response) => {
                    const result = await showResponse(response, resultDetailsStatus);
                    if (!result) return;
                    if (!response.ok) {
                        throw new Error(result.message || 'Keterangan hasil wawancara gagal disimpan.');
                    }

                    resultDetailsStatus.textContent = result.message;
                })
                .catch((error) => {
                    resultDetailsStatus.textContent = error.message || 'Terjadi kesalahan saat menyimpan keterangan hasil wawancara.';
                })
                .finally(() => {
                    button.disabled = false;
                });
        });

        resultDetailsForm.addEventListener('input', () => {
            resultDetailsStatus.textContent = 'Ada perubahan yang belum disimpan.';
        });
        resultDetailsForm.addEventListener('change', () => {
            resultDetailsStatus.textContent = 'Ada perubahan yang belum disimpan.';
        });
    })();
</script>
@endsection