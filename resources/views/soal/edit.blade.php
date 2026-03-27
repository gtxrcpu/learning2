@extends('layouts.forms')

@section('title', 'Edit Soal - Google Forms Style')

@section('content')
<!-- Sidebar -->
<div class="questions-sidebar">
    <div class="sidebar-header">
        <h6>QUESTION ({{ $sesi->jumlah_soal }})</h6>
        <button class="btn btn-sm btn-light">
            <i class="fas fa-plus"></i>
        </button>
    </div>
    
    <div class="questions-list">
        @foreach($sesi->soal as $item)
        <div class="question-item {{ $item->id == $soal->id ? 'active' : '' }}" 
            onclick="window.location='{{ route('soal.edit', $item->id) }}'">
            <div class="question-number">{{ $item->urutan }}. {{ Str::limit(strip_tags($item->konten), 30) }}</div>
            <div class="question-type">
                <i class="fas fa-check-circle"></i> Multiple choice
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mt-3 p-3 bg-light rounded">
        <i class="fas fa-clipboard-check me-2"></i>
        <small>Result Screen</small><br>
        <small class="text-muted">Set your Passed/Failed message</small>
    </div>
</div>

<!-- Main Content -->
<div class="content-area">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    <form action="{{ route('soal.update', $soal->id) }}" method="POST" id="soalForm">
        @csrf
        @method('PUT')
        
        <!-- Question Card -->
        <div class="question-card">
            <div class="question-header">
                <div style="flex: 1;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="fas fa-check-circle" id="tipeIconEdit"></i>
                        <select name="tipe" id="tipeSelectEdit" class="form-select form-select-sm" style="width: auto;" onchange="switchTipeSoalEdit(this.value)">
                            <option value="pilihan_ganda" {{ $soal->tipe == 'pilihan_ganda' ? 'selected' : '' }}>Multiple choice</option>
                            <option value="essay" {{ $soal->tipe == 'essay' ? 'selected' : '' }}>Essay</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Question {{ $soal->urutan }}</strong>
                    </div>
                    
                    <textarea name="konten" class="question-title-input" 
                        placeholder="What does UI stand for in the context of design?" rows="2" required>{{ strip_tags($soal->konten) }}</textarea>
                </div>
                
                <div class="d-flex align-items-start">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="required{{ $soal->id }}" checked>
                        <label class="form-check-label small" for="required{{ $soal->id }}">Required</label>
                    </div>
                    <button type="button" class="btn btn-sm btn-light ms-2">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                </div>
            </div>
            
            <!-- Question Image (optional) -->
            <div class="mb-3 position-relative">
                <div class="bg-light rounded p-4 text-center" style="border: 2px dashed #dadce0;">
                    <i class="fas fa-image fa-2x text-muted mb-2"></i>
                    <p class="text-muted small mb-0">Click to add image</p>
                </div>
            </div>
            
            <!-- Tabs -->
            <div class="mb-3">
                <ul class="nav nav-pills nav-fill" style="background: #f1f3f4; border-radius: 8px; padding: 4px;">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" style="border-radius: 6px;">Choices</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" style="border-radius: 6px;">Multiple answer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" style="border-radius: 6px;">Answer with image</a>
                    </li>
                </ul>
            </div>
            
            <!-- Answer Options -->
            <div id="optionsList" class="mb-3" {{ $soal->tipe == 'essay' ? 'style=display:none' : '' }}>
                @foreach($soal->jawaban as $index => $jawaban)
                <div class="option-item" id="option{{ $index }}">
                    <div class="drag-handle">
                        <i class="fas fa-grip-vertical"></i>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jawaban_correct" 
                            {{ $jawaban->is_correct ? 'checked' : '' }}
                            onchange="setCorrect({{ $index }})">
                    </div>
                    <input type="text" class="option-input" name="jawaban[{{ $index }}][konten]" 
                        value="{{ $jawaban->konten }}" placeholder="Option {{ $index + 1 }}" {{ $soal->tipe == 'essay' ? '' : 'required' }}>
                    <input type="hidden" name="jawaban[{{ $index }}][is_correct]" 
                        value="{{ $jawaban->is_correct ? '1' : '0' }}" id="correct_{{ $index }}">
                    <div class="delete-option" onclick="removeOption({{ $index }})">
                        <i class="fas fa-trash"></i>
                    </div>
                </div>
                @endforeach
            </div>
            
            <button type="button" id="addAnswerBtnEdit" class="add-option-btn" onclick="addOption()" {{ $soal->tipe == 'essay' ? 'style=display:none' : '' }}>
                <i class="fas fa-plus me-2"></i>Add answers
            </button>

            {{-- Essay Area --}}
            <div id="essayAreaEdit" style="display: {{ $soal->tipe == 'essay' ? 'block' : 'none' }};">
                <div class="p-3 rounded" style="background: #f8fafc; border: 1.5px dashed #94a3b8;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="fas fa-pen-alt text-muted"></i>
                        <span class="text-muted small fw-semibold">Area Jawaban Essay</span>
                    </div>
                    <p class="text-muted small mb-0">
                        Soal bertipe essay tidak memerlukan opsi jawaban. Peserta akan mengetikkan jawaban secara bebas.
                    </p>
                    <label class="form-label small mt-2">Kunci Jawaban <span class="text-muted">(Opsional)</span></label>
                    <textarea name="kunci_essay" class="form-control" rows="2"
                        placeholder="Kunci jawaban atau rubrik penilaian untuk referensi pengajar..."
                        style="font-size: 13px; resize: vertical;"></textarea>
                </div>
            </div>
            
            <!-- Settings -->
            <div class="question-settings">
                <div class="setting-item">
                    <label class="setting-label">Randomize Order</label>
                    <select class="setting-input">
                        <option>Keep choices in current order</option>
                        <option>Randomize</option>
                    </select>
                </div>
                
                <div class="setting-item">
                    <label class="setting-label">Estimation time</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="number" name="poin" class="setting-input" value="{{ $soal->poin }}" 
                            style="width: 60px;">
                        <span>Mins</span>
                    </div>
                </div>
                
                <div class="setting-item">
                    <label class="setting-label">Mark as point</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="number" class="setting-input" value="1" style="width: 60px;">
                        <span>Points 🏆</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary px-5">
                <i class="fas fa-save me-2"></i>Save Changes
            </button>
        </div>
    </form>
    
    <!-- Next Question Card Preview -->
    @if($sesi->soal->count() > $soal->urutan)
    <div class="question-card mt-3" style="opacity: 0.6;">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span>Multiple choice</span>
        </div>
        <div class="mt-2">
            <strong>Question {{ $soal->urutan + 1 }}</strong>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    let optionCount = {{ $soal->jawaban->count() }};

    /* ── Switch Tipe Soal (Edit) ── */
    function switchTipeSoalEdit(tipe) {
        const optionsList    = document.getElementById('optionsList');
        const addBtn         = document.getElementById('addAnswerBtnEdit');
        const essayAreaEdit  = document.getElementById('essayAreaEdit');
        const tipeIconEdit   = document.getElementById('tipeIconEdit');

        if (tipe === 'essay') {
            if (optionsList) { optionsList.style.transition = 'opacity 0.25s'; optionsList.style.opacity = '0'; setTimeout(() => { optionsList.style.display = 'none'; optionsList.style.opacity = '1'; }, 250); }
            if (addBtn)      { addBtn.style.display = 'none'; }
            if (essayAreaEdit) {
                essayAreaEdit.style.display = 'block';
                essayAreaEdit.style.opacity = '0';
                essayAreaEdit.style.transition = 'opacity 0.25s';
                setTimeout(() => { essayAreaEdit.style.opacity = '1'; }, 10);
            }
            document.querySelectorAll('#optionsList input.option-input').forEach(i => i.removeAttribute('required'));
            if (tipeIconEdit) tipeIconEdit.className = 'fas fa-pen-alt';
        } else {
            if (essayAreaEdit) { essayAreaEdit.style.transition = 'opacity 0.25s'; essayAreaEdit.style.opacity = '0'; setTimeout(() => { essayAreaEdit.style.display = 'none'; essayAreaEdit.style.opacity = '1'; }, 250); }
            if (optionsList) {
                optionsList.style.display = 'block';
                optionsList.style.opacity = '0';
                optionsList.style.transition = 'opacity 0.25s';
                setTimeout(() => { optionsList.style.opacity = '1'; }, 10);
            }
            if (addBtn) { addBtn.style.display = 'inline-flex'; }
            document.querySelectorAll('#optionsList input.option-input').forEach(i => i.setAttribute('required', ''));
            if (tipeIconEdit) tipeIconEdit.className = 'fas fa-check-circle';
        }
        console.log('[switchTipeSoalEdit] switched to:', tipe);
    }

    /* ── Init ── */
    document.addEventListener('DOMContentLoaded', function() {
        const tipeEl = document.getElementById('tipeSelectEdit');
        if (tipeEl) switchTipeSoalEdit(tipeEl.value);
    });

    function addOption() {
        optionCount++;
        const optionHtml = `
            <div class="option-item" id="option${optionCount}">
                <div class="drag-handle">
                    <i class="fas fa-grip-vertical"></i>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jawaban_correct" 
                        onchange="setCorrect(${optionCount})">
                </div>
                <input type="text" class="option-input" name="jawaban[${optionCount}][konten]" 
                    placeholder="Option ${optionCount + 1}" required>
                <input type="hidden" name="jawaban[${optionCount}][is_correct]" 
                    value="0" id="correct_${optionCount}">
                <div class="delete-option" onclick="removeOption(${optionCount})">
                    <i class="fas fa-trash"></i>
                </div>
            </div>
        `;
        document.getElementById('optionsList').insertAdjacentHTML('beforeend', optionHtml);
    }
    
    function removeOption(id) {
        const option = document.getElementById('option' + id);
        if(option && document.querySelectorAll('.option-item').length > 2) {
            option.remove();
        } else {
            alert('Minimal harus ada 2 opsi jawaban!');
        }
    }
    
    function setCorrect(id) {
        // Reset all
        document.querySelectorAll('[id^="correct_"]').forEach(input => {
            input.value = '0';
        });
        
        // Set selected
        const correctInput = document.getElementById('correct_' + id);
        if(correctInput) {
            correctInput.value = '1';
        }
    }
</script>
@endpush
