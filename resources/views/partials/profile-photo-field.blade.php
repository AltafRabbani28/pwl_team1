@php
    $photoUser = $photoUser ?? auth()->user();
    $currentPhotoUrl = $photoUser->profilePhotoUrl();
    $initial = strtoupper(substr($photoUser->name, 0, 1));
@endphp

<div class="p-4 sm:p-5 rounded-xl bg-[#F8FBF9] border border-[#D5E6DC] space-y-3">
    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
        <!-- Pratinjau Foto Profil -->
        <div class="relative w-20 h-20 rounded-full overflow-hidden border-2 border-[#C6E2D2] shadow-xs shrink-0 bg-gradient-to-tr from-[#0F4C3A] to-[#157358] flex items-center justify-center">
            <img id="profile-photo-preview-img"
                 src="{{ $currentPhotoUrl ?? '' }}"
                 alt="Foto Profil {{ $photoUser->name }}"
                 class="w-full h-full object-cover {{ $currentPhotoUrl ? '' : 'hidden' }}">
            <span id="profile-photo-fallback"
                  class="text-2xl font-extrabold text-white select-none {{ $currentPhotoUrl ? 'hidden' : '' }}">
                {{ $initial }}
            </span>
        </div>

        <div class="flex-1 min-w-0 space-y-2">
            <div>
                <p class="text-xs font-bold text-slate-800">Foto Profil Akun</p>
                <p class="text-[11px] text-slate-500 leading-relaxed">
                    Format JPG, PNG, atau WebP (maks. 2 MB). Anda dapat memotong, memperbesar, atau memutar foto sebelum menyimpan.
                </p>
            </div>

            <input type="file" id="profile_photo" name="profile_photo"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                   class="hidden">
            <input type="hidden" id="remove_profile_photo" name="remove_profile_photo" value="0">

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btn-choose-profile-photo"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#0F4C3A] hover:bg-[#0A3629] text-white text-xs font-bold transition shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ $currentPhotoUrl ? 'Ganti Foto' : 'Unggah Foto' }}</span>
                </button>

                <button type="button" id="btn-edit-profile-photo"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-[#E8F4EE] text-[#0D4A38] border border-[#C6E2D2] text-xs font-bold transition {{ $currentPhotoUrl ? '' : 'hidden' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Edit Foto</span>
                </button>

                <button type="button" id="btn-remove-profile-photo"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold transition {{ $currentPhotoUrl ? '' : 'hidden' }}">
                    <span>Hapus Foto</span>
                </button>
            </div>

            <p id="profile-photo-status" class="text-[11px] font-medium text-[#0F4C3A] hidden"></p>
            @error('profile_photo')
                <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<!-- Modal Editor Foto Profil (Geser, Zoom, Putar) -->
<div id="profile-photo-editor-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl p-5 sm:p-6 space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Edit Foto Profil</h3>
                <p class="text-xs text-slate-500 mt-0.5">Geser foto untuk mengatur posisi, lalu atur zoom atau rotasi.</p>
            </div>
            <button type="button" id="btn-close-photo-editor" class="text-slate-400 hover:text-slate-600" aria-label="Tutup editor foto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="flex justify-center">
            <canvas id="profile-photo-canvas" width="280" height="280"
                    class="rounded-2xl border border-slate-200 bg-slate-100 cursor-grab active:cursor-grabbing touch-none select-none"></canvas>
        </div>

        <div class="space-y-3">
            <div class="flex items-center gap-3">
                <label for="profile-photo-zoom" class="text-xs font-bold text-slate-700 w-12">Zoom</label>
                <input type="range" id="profile-photo-zoom" min="1" max="3" step="0.05" value="1"
                       class="flex-1 accent-[#0F4C3A]">
                <span id="profile-photo-zoom-label" class="text-xs font-mono text-slate-500 w-10 text-right">1.0x</span>
            </div>

            <div class="flex items-center justify-between gap-2">
                <button type="button" id="btn-rotate-photo"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Putar 90°</span>
                </button>
                <button type="button" id="btn-reset-photo-transform"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                    Reset Posisi
                </button>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
            <button type="button" id="btn-cancel-photo-editor"
                    class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 rounded-lg border border-slate-200">
                Batal
            </button>
            <button type="button" id="btn-apply-photo-editor"
                    class="px-4 py-2 bg-[#0F4C3A] hover:bg-[#0A3629] text-white text-xs font-bold rounded-lg shadow-xs transition">
                Terapkan Foto
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const fileInput = document.getElementById('profile_photo');
        const removeInput = document.getElementById('remove_profile_photo');
        const previewImg = document.getElementById('profile-photo-preview-img');
        const fallbackEl = document.getElementById('profile-photo-fallback');
        const statusEl = document.getElementById('profile-photo-status');
        const chooseBtn = document.getElementById('btn-choose-profile-photo');
        const editBtn = document.getElementById('btn-edit-profile-photo');
        const removeBtn = document.getElementById('btn-remove-profile-photo');

        const modal = document.getElementById('profile-photo-editor-modal');
        const canvas = document.getElementById('profile-photo-canvas');
        const ctx = canvas ? canvas.getContext('2d') : null;
        const zoomInput = document.getElementById('profile-photo-zoom');
        const zoomLabel = document.getElementById('profile-photo-zoom-label');
        const rotateBtn = document.getElementById('btn-rotate-photo');
        const resetBtn = document.getElementById('btn-reset-photo-transform');
        const closeBtn = document.getElementById('btn-close-photo-editor');
        const cancelBtn = document.getElementById('btn-cancel-photo-editor');
        const applyBtn = document.getElementById('btn-apply-photo-editor');

        if (!fileInput || !previewImg || !modal || !canvas || !ctx) return;

        let activeSourceUrl = previewImg.getAttribute('src') || '';
        let objectUrl = null;
        let editorImage = null;
        let zoom = 1;
        let rotation = 0;
        let offsetX = 0;
        let offsetY = 0;
        let isDragging = false;
        let dragStartX = 0;
        let dragStartY = 0;

        const showStatus = (message) => {
            if (!statusEl) return;
            if (message) {
                statusEl.textContent = message;
                statusEl.classList.remove('hidden');
            } else {
                statusEl.textContent = '';
                statusEl.classList.add('hidden');
            }
        };

        const setHasPhotoUI = (hasPhoto) => {
            previewImg.classList.toggle('hidden', !hasPhoto);
            if (fallbackEl) fallbackEl.classList.toggle('hidden', hasPhoto);
            if (editBtn) editBtn.classList.toggle('hidden', !hasPhoto);
            if (removeBtn) removeBtn.classList.toggle('hidden', !hasPhoto);
            if (chooseBtn) {
                const labelSpan = chooseBtn.querySelector('span');
                if (labelSpan) labelSpan.textContent = hasPhoto ? 'Ganti Foto' : 'Unggah Foto';
            }
        };

        const drawEditor = () => {
            if (!editorImage) return;
            const size = canvas.width;
            const half = size / 2;
            const radius = 120;

            ctx.clearRect(0, 0, size, size);
            ctx.fillStyle = '#f1f5f9';
            ctx.fillRect(0, 0, size, size);

            const isQuarterTurn = Math.abs(rotation % 180) === 90;
            const imgW = isQuarterTurn ? editorImage.naturalHeight : editorImage.naturalWidth;
            const imgH = isQuarterTurn ? editorImage.naturalWidth : editorImage.naturalHeight;
            const baseScale = Math.max((radius * 2) / imgW, (radius * 2) / imgH);
            const scale = baseScale * zoom;

            ctx.save();
            ctx.translate(half + offsetX, half + offsetY);
            ctx.rotate((rotation * Math.PI) / 180);
            ctx.scale(scale, scale);
            ctx.drawImage(editorImage, -editorImage.naturalWidth / 2, -editorImage.naturalHeight / 2);
            ctx.restore();

            // Vignette luar lingkaran pratinjau
            ctx.save();
            ctx.fillStyle = 'rgba(15, 23, 42, 0.45)';
            ctx.beginPath();
            ctx.rect(0, 0, size, size);
            ctx.arc(half, half, radius, 0, Math.PI * 2, true);
            ctx.fill('evenodd');

            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.arc(half, half, radius, 0, Math.PI * 2);
            ctx.stroke();
            ctx.restore();
        };

        const resetTransform = () => {
            zoom = 1;
            rotation = 0;
            offsetX = 0;
            offsetY = 0;
            if (zoomInput) zoomInput.value = '1';
            if (zoomLabel) zoomLabel.textContent = '1.0x';
            drawEditor();
        };

        const openEditorWithUrl = (url) => {
            if (!url) return;
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                editorImage = img;
                resetTransform();
                modal.classList.remove('hidden');
            };
            img.src = url;
        };

        const closeEditor = () => {
            modal.classList.add('hidden');
            isDragging = false;
        };

        chooseBtn?.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) return;

            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            activeSourceUrl = objectUrl;

            previewImg.src = objectUrl;
            removeInput.value = '0';
            setHasPhotoUI(true);
            showStatus('Foto dipilih. Klik "Simpan Perubahan" untuk menerapkan ke akun Anda.');
            openEditorWithUrl(objectUrl);
        });

        editBtn?.addEventListener('click', () => {
            if (activeSourceUrl) {
                openEditorWithUrl(activeSourceUrl);
            }
        });

        removeBtn?.addEventListener('click', () => {
            fileInput.value = '';
            removeInput.value = '1';
            activeSourceUrl = '';
            previewImg.removeAttribute('src');
            setHasPhotoUI(false);
            showStatus('Foto profil ditandai untuk dihapus. Klik "Simpan Perubahan" untuk mengonfirmasi.');
        });

        zoomInput?.addEventListener('input', () => {
            zoom = parseFloat(zoomInput.value) || 1;
            if (zoomLabel) zoomLabel.textContent = zoom.toFixed(1) + 'x';
            drawEditor();
        });

        rotateBtn?.addEventListener('click', () => {
            rotation = (rotation + 90) % 360;
            drawEditor();
        });

        resetBtn?.addEventListener('click', resetTransform);
        closeBtn?.addEventListener('click', closeEditor);
        cancelBtn?.addEventListener('click', closeEditor);
        modal.addEventListener('click', (event) => {
            if (event.target === modal) closeEditor();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeEditor();
        });

        canvas.addEventListener('pointerdown', (event) => {
            isDragging = true;
            dragStartX = event.clientX - offsetX;
            dragStartY = event.clientY - offsetY;
            canvas.setPointerCapture(event.pointerId);
        });

        canvas.addEventListener('pointermove', (event) => {
            if (!isDragging) return;
            offsetX = event.clientX - dragStartX;
            offsetY = event.clientY - dragStartY;
            drawEditor();
        });

        canvas.addEventListener('pointerup', (event) => {
            isDragging = false;
            try {
                canvas.releasePointerCapture(event.pointerId);
            } catch (_) {}
        });

        applyBtn?.addEventListener('click', () => {
            if (!editorImage) return;

            const outSize = 400;
            const outCanvas = document.createElement('canvas');
            outCanvas.width = outSize;
            outCanvas.height = outSize;
            const outCtx = outCanvas.getContext('2d');
            if (!outCtx) return;

            const ratio = outSize / 240;
            const isQuarterTurn = Math.abs(rotation % 180) === 90;
            const imgW = isQuarterTurn ? editorImage.naturalHeight : editorImage.naturalWidth;
            const imgH = isQuarterTurn ? editorImage.naturalWidth : editorImage.naturalHeight;
            const baseScale = Math.max(outSize / imgW, outSize / imgH);
            const scale = baseScale * zoom;

            outCtx.fillStyle = '#ffffff';
            outCtx.fillRect(0, 0, outSize, outSize);
            outCtx.save();
            outCtx.translate(outSize / 2 + offsetX * ratio, outSize / 2 + offsetY * ratio);
            outCtx.rotate((rotation * Math.PI) / 180);
            outCtx.scale(scale, scale);
            outCtx.drawImage(editorImage, -editorImage.naturalWidth / 2, -editorImage.naturalHeight / 2);
            outCtx.restore();

            outCanvas.toBlob((blob) => {
                if (!blob) return;

                const editedFile = new File([blob], 'foto-profil.jpg', { type: 'image/jpeg' });
                const dt = new DataTransfer();
                dt.items.add(editedFile);
                fileInput.files = dt.files;

                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = URL.createObjectURL(blob);
                activeSourceUrl = objectUrl;
                previewImg.src = objectUrl;
                removeInput.value = '0';
                setHasPhotoUI(true);
                showStatus('Hasil edit foto siap. Klik "Simpan Perubahan" untuk menyimpan.');
                closeEditor();
            }, 'image/jpeg', 0.92);
        });
    })();
</script>
@endpush
