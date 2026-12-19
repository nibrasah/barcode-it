@extends('layouts.app')

@section('title', 'الطباعة - نظام اللوحات والبطاقات الأكاديمية')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/print.css') }}?v={{ filemtime(public_path('css/print.css')) }}">
<style>
    @media print {
        @page {
            size: {{ match ($paperSize) {
                'a3'           => 'A3 portrait',
                'a4_landscape' => 'A4 landscape',
                default        => 'A4 portrait',
            } }};
            margin: 0;
        }
    }
</style>
@endpush

@section('content')
@php
    $isBadgeTemplate = in_array($template, ['badge_horizontal', 'badge_vertical'], true);
@endphp

<form id="printSettingsForm" method="GET" action="{{ route('professors.print') }}" class="print-controls no-print">
    <input type="hidden" name="ids" id="printIdsInput" value="{{ $professors->pluck('id')->implode(',') }}">

    <div class="control-group" style="min-width:170px;">
        <label for="template">النموذج</label>
        <select name="template" id="template" class="form-select" onchange="this.form.submit()">
            @foreach ($templates as $key => $label)
                <option value="{{ $key }}" @selected($template === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="control-group" style="min-width:155px;">
        <label for="paper_size">حجم واتجاه الورق</label>
        <select name="paper_size" id="paper_size" class="form-select" onchange="this.form.submit()">
            <option value="a3" @selected($paperSize === 'a3')>A3 (طولي)</option>
            <option value="a4" @selected($paperSize === 'a4')>A4 (طولي)</option>
            <option value="a4_landscape" @selected($paperSize === 'a4_landscape')>A4 (عرضي - لوحة)</option>
        </select>
    </div>

    @if (!$isBadgeTemplate)
        @if ($paperSize !== 'a4_landscape')
            <div class="control-group">
                <label for="per_page">عدد اللوحات في الورقة</label>
                <select name="per_page" id="per_page" class="form-select" onchange="this.form.submit()">
                    <option value="1" @selected($perPage === 1)>1 لوحة في الصفحة</option>
                    <option value="2" @selected($perPage === 2)>2 لوحتان في الصفحة</option>
                    <option value="3" @selected($perPage === 3)>3 لوحات في الصفحة</option>
                    <option value="4" @selected($perPage === 4)>4 لوحات في الصفحة</option>
                    <option value="5" @selected($perPage === 5)>5 لوحات في الصفحة</option>
                    <option value="6" @selected($perPage === 6)>6 لوحات في الصفحة</option>
                    <option value="7" @selected($perPage === 7)>7 لوحات في الصفحة</option>
                    <option value="8" @selected($perPage === 8)>8 لوحات في الصفحة</option>
                </select>
            </div>
        @else
            <input type="hidden" name="per_page" value="1">
        @endif
    @else
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <div class="control-group" style="min-width:140px;">
            <label>التوزيع التلقائي للباج</label>
            <div class="form-control" style="background:#f8fafc;color:#334155;font-size:0.85rem;height:40px;display:flex;align-items:center;padding:0 12px;">
                {{ $effectivePerPage }} باج في الورقة
            </div>
        </div>
    @endif

    @if ($isBadgeTemplate)
        <div class="control-group" style="min-width:150px;">
            <label for="badge_size">مقاس الباج</label>
            <select name="badge_size" id="badge_size" class="form-select" onchange="this.form.submit()">
                @foreach ($badgeSizes as $key => $dim)
                    <option value="{{ $key }}" @selected($badgeSize === $key)>{{ $dim['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="control-group" style="min-width:175px;">
            <label for="badge_role">صفة المشاركة / اللجنة</label>
            <input type="text" name="badge_role" id="badge_role" value="{{ $badgeRole }}" class="form-control" placeholder="مثال: اللجنة العلمية، ضيف...">
        </div>

        <div class="control-group" style="min-width:auto;">
            <label>لون شريط اللجنة</label>
            <input type="hidden" name="badge_role_color" id="badgeRoleColorInput" value="{{ $badgeRoleColor }}">
            <div class="color-swatch-group">
                @foreach ($badgeRoleColors as $hex => $colorLabel)
                    <button type="button"
                            class="color-swatch {{ $badgeRoleColor === $hex ? 'active' : '' }}"
                            style="background:{{ $hex }};"
                            title="{{ $colorLabel }}"
                            onclick="selectRoleColor('{{ $hex }}', this)"></button>
                @endforeach
            </div>
        </div>

        <div class="control-group" style="min-width:170px;">
            <label for="event_name">الحدث (أعلى الباج)</label>
            <input type="text" name="event_name" id="event_name" value="{{ $eventName }}" class="form-control" placeholder="مثال: المؤتمر العلمي">
        </div>

        <div class="control-group" style="min-width:190px;">
            <label for="event_details">تفاصيل الحدث (أسفل الباج)</label>
            <input type="text" name="event_details" id="event_details" value="{{ $eventDetails }}" class="form-control" placeholder="مثال: جامعة بابل • 2026">
        </div>

        <div class="control-group" style="min-width:200px;">
            <label for="badgeLogosInput">شعارات المؤتمر (عدة صور)</label>
            <div style="display:flex;gap:6px;align-items:center;">
                <input type="file" id="badgeLogosInput" accept="image/*" multiple class="form-control" style="padding:5px 8px;font-size:0.8rem;">
                <button type="button" class="btn btn-sm btn-outline" onclick="clearBadgeLogos()">مسح</button>
            </div>
        </div>

        <div class="control-group" style="min-width:180px;">
            <label for="qr_center_text">نص أسفل الباركود</label>
            <input type="text" name="qr_center_text" id="qr_center_text" value="{{ $qrCenterText }}" class="form-control" placeholder="كلية تكنلوجيا المعلومات">
        </div>
    @else
        <input type="hidden" name="qr_center_text" value="{{ $qrCenterText }}">
    @endif

    <div class="control-group" style="min-width:auto;">
        <input type="hidden" name="show_qr" value="0">
        <label style="display:flex;align-items:center;gap:7px;cursor:pointer;margin-bottom:8px;">
            <input type="checkbox" name="show_qr" value="1" @checked($showQr) onchange="this.form.submit()">
            <span>إظهار الباركود</span>
        </label>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-right:auto;">
        <button type="button" class="btn btn-primary" onclick="openPickerModal()">
            اختيار التدريسيين ({{ $professors->count() }})
        </button>
        <button type="submit" class="btn btn-outline">تحديث المعاينة</button>
        <button type="button" class="btn btn-success" onclick="handlePrint()">طباعة الآن</button>
        <button type="button" class="btn btn-primary" id="exportPdfBtn" onclick="exportPdf()">تصدير PDF</button>
        <a href="{{ route('professors.index') }}" class="btn btn-outline">رجوع للقائمة</a>
    </div>
</form>

@if ($showQr && $missingUrlCount > 0)
    <div class="alert alert-danger no-print" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <span>تنبيه: يوجد <strong>{{ $missingUrlCount }}</strong> تدريسي بدون رابط باركود (URL). تم تمييزهم بعلامة «بدون رابط» حتى لا يُطبع باركود لا يعمل.</span>
        <a href="{{ route('professors.index') }}" class="btn btn-sm btn-outline">إضافة الروابط</a>
    </div>
@endif

@php
    $qrSizeMm = match (true) {
        $template === 'word_blue' && $paperSize === 'a3' => match ($perPage) {
            1 => 115,
            2 => 105,
            3 => 95,
            4 => 76,
            5 => 60,
            6 => 49,
            7 => 41,
            default => 35,
        },
        $template === 'word_blue' && $paperSize === 'a4_landscape' => 92,
        $template === 'word_blue' => match ($perPage) {
            1 => 88,
            2 => 78,
            3 => 68,
            4 => 54,
            5 => 43,
            6 => 34,
            7 => 28,
            default => 24,
        },
        $template === 'badge_horizontal' => $badgeSize === '100x70' ? 25 : 19,
        $template === 'badge_vertical'   => $badgeSize === '100x70' ? 27 : 21,
        default => 24,
    };
@endphp

<div class="sheet-wrapper" id="sheetWrapper">
    @forelse ($pages as $pageProfessors)
        <div class="paper-sheet paper-{{ $paperSize }} {{ $isBadgeTemplate ? 'layout-badge-sheet' : 'per-page-' . $perPage }}">
            @if (!$isBadgeTemplate)
                <div class="sheet-frame">
                    @foreach ($pageProfessors as $prof)
                        @include('professors.partials.board-card')
                    @endforeach
                </div>
            @else
                @foreach ($pageProfessors as $prof)
                    @if ($template === 'badge_horizontal')
                        @include('professors.partials.badge-horizontal')
                    @else
                        @include('professors.partials.badge-vertical')
                    @endif
                @endforeach
            @endif
        </div>
    @empty
        <div class="card" style="padding:40px;text-align:center;">
            لا يوجد تدريسيون محددون للطباعة. اضغط على <strong>اختيار التدريسيين</strong> لإضافة الأسماء إلى الورقة.
        </div>
    @endforelse
</div>

@include('professors.partials.picker-modal')
@endsection

@push('scripts')
@php
    $allProfessorsJson = $allProfessors->map(fn ($p) => [
        'id'         => $p->id,
        'full_title' => $p->full_title,
        'rank_label' => $p->rank_label,
        'has_url'    => $p->hasQrUrl(),
    ])->values();
@endphp
<script>
    const allProfs = @json($allProfessorsJson);
    const perPageLimit = {{ $effectivePerPage }};
    const missingUrlCount = {{ $showQr ? $missingUrlCount : 0 }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let reservedIds = @json($professors->pluck('id')->values());

    const pickerModal = document.getElementById('pickerModal');
    const availableList = document.getElementById('availableList');
    const reservedList = document.getElementById('reservedList');
    const pickerSearch = document.getElementById('pickerSearch');
    const reservedCountLabel = document.getElementById('reservedCountLabel');
    const pickerStatusHint = document.getElementById('pickerStatusHint');

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function openPickerModal() {
        renderPickerLists();
        pickerModal.classList.add('open');
        pickerSearch.focus();
    }

    function closePickerModal() {
        pickerModal.classList.remove('open');
    }

    pickerModal.addEventListener('click', (e) => {
        if (e.target === pickerModal) closePickerModal();
    });

    function addProfessorToSheet(id) {
        if (!reservedIds.includes(id)) {
            reservedIds.push(id);
            renderPickerLists();
        }
    }

    function removeProfessorFromSheet(id) {
        reservedIds = reservedIds.filter(item => item !== id);
        renderPickerLists();
    }

    function clearReserved() {
        reservedIds = [];
        renderPickerLists();
    }

    function renderPickerLists() {
        const query = pickerSearch.value.trim().toLowerCase();
        const reservedSet = new Set(reservedIds);

        const available = allProfs.filter(p => !reservedSet.has(p.id) && (!query || p.full_title.toLowerCase().includes(query)));
        availableList.innerHTML = available.map(p => `
            <div class="picker-item">
                <div>
                    <div style="font-weight:700;">${escapeHtml(p.full_title)}</div>
                    <div style="font-size:0.75rem;color:#64748b;">${escapeHtml(p.rank_label)} ${p.has_url ? '• لديه رابط' : '• بدون رابط'}</div>
                </div>
                <button type="button" class="btn btn-sm btn-primary" onclick="addProfessorToSheet(${p.id})">إضافة +</button>
            </div>
        `).join('') || '<div style="padding:20px;text-align:center;color:#64748b;">لا توجد أسماء متاحة مطابقة للبحث.</div>';

        const profById = new Map(allProfs.map(p => [p.id, p]));
        reservedList.innerHTML = reservedIds.map((id, idx) => {
            const p = profById.get(id);
            if (!p) return '';
            return `
                <div class="picker-item">
                    <div>
                        <span class="badge badge-blue" style="margin-left:6px;">${idx + 1}</span>
                        <strong>${escapeHtml(p.full_title)}</strong>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline" style="color:#dc2626;border-color:#fecaca;" onclick="removeProfessorFromSheet(${p.id})">إزالة</button>
                </div>
            `;
        }).join('') || '<div style="padding:20px;text-align:center;color:#64748b;">لم يتم اختيار أي تدريسي بعد.</div>';

        reservedCountLabel.textContent = reservedIds.length;
        const pagesNeeded = Math.max(1, Math.ceil(reservedIds.length / perPageLimit));
        pickerStatusHint.textContent = reservedIds.length === 0
            ? 'أضف الأسماء من القائمة اليمنى لإدراجها في الورقة.'
            : `سيتم توزيع (${reservedIds.length}) تدريسي على ${pagesNeeded} ورقة (بمعدل ${perPageLimit} في الورقة).`;
    }

    function applyReservedToSheet() {
        if (reservedIds.length === 0) {
            alert('يرجى إضافة تدريسي واحد على الأقل للورقة.');
            return;
        }
        document.getElementById('printIdsInput').value = reservedIds.join(',');
        document.getElementById('printSettingsForm').submit();
    }

    // Kashida stretching + auto-fit for Door Board names, and auto-fit for Badges
    const CONNECTING_ARABIC = new Set('بتثجحخسشصضطظعغفقكلمنهيئ');
    const ARABIC_LETTER_RE = /[\u0621-\u064A]/;

    function stretchWordWithKashida(text) {
        const chars = Array.from(text);
        const slots = [];
        for (let i = 0; i < chars.length - 1; i++) {
            if (CONNECTING_ARABIC.has(chars[i]) && ARABIC_LETTER_RE.test(chars[i + 1])) {
                slots.push(i);
            }
        }
        return { chars, slots };
    }

    function measureTextWidth(el) {
        const range = document.createRange();
        range.selectNodeContents(el);
        return range.getBoundingClientRect().width;
    }

    function applyKashidaAndFit() {
        // 1. Door board: shrink if too wide/tall, otherwise stretch words with Kashida (ـ) to fill width with no gaps
        document.querySelectorAll('.js-kashida-name').forEach(el => {
            if (el.clientWidth < 40) return;
            const frame = el.closest('.inner-frame');
            const maxH = frame ? frame.clientHeight - 4 : 9999;
            const raw = el.dataset.raw || el.textContent.trim();
            el.textContent = raw;
            el.style.fontSize = '';

            let size = parseFloat(getComputedStyle(el).fontSize);
            while (size > 16 && (measureTextWidth(el) > el.clientWidth - 2 || el.scrollHeight > maxH)) {
                size -= 1;
                el.style.fontSize = size + 'px';
            }

            const targetWidth = el.clientWidth * 0.97;
            if (measureTextWidth(el) >= targetWidth) return;

            const { chars, slots } = stretchWordWithKashida(raw);
            if (slots.length === 0) return;

            const counts = new Array(slots.length).fill(0);
            let step = 0;
            let guard = 0;
            while (measureTextWidth(el) < targetWidth && guard < 120) {
                const idx = slots.length - 1 - (step % slots.length);
                counts[idx]++;
                let built = '';
                for (let i = 0; i < chars.length; i++) {
                    built += chars[i];
                    const slotPos = slots.indexOf(i);
                    if (slotPos !== -1 && counts[slotPos] > 0) {
                        built += 'ـ'.repeat(counts[slotPos]);
                    }
                }
                const prev = el.textContent;
                el.textContent = built;
                if (measureTextWidth(el) > el.clientWidth - 1) {
                    el.textContent = prev;
                    break;
                }
                step++;
                guard++;
            }
        });

        // 2. Badges: shrink name if taller/wider than container
        document.querySelectorAll('.qr-card-badge .badge-name').forEach(el => {
            el.style.fontSize = '';
            const card = el.closest('.badge-body');
            if (!card) return;
            let size = parseFloat(getComputedStyle(el).fontSize);
            while (size > 10 && (el.scrollWidth > el.clientWidth + 1 || card.scrollHeight > card.clientHeight + 1)) {
                size -= 0.8;
                el.style.fontSize = size + 'px';
            }
        });
    }

    // Conference Logos (uploaded & stored on server session)
    const badgeLogosInput = document.getElementById('badgeLogosInput');
    const initialLogos = @json($badgeLogos);

    function renderBadgeLogos(logos) {
        document.querySelectorAll('.js-badge-logos').forEach(container => {
            if (!logos || logos.length === 0) {
                container.innerHTML = '';
                container.classList.remove('has-logos');
                return;
            }
            container.innerHTML = logos.map(src => `<img src="${escapeHtml(src)}" class="badge-logo-img" alt="شعار" onerror="this.style.display='none'">`).join('');
            container.classList.add('has-logos');
        });
        applyKashidaAndFit();
    }

    async function clearBadgeLogos() {
        try {
            const res = await fetch('{{ route('professors.print.logos.clear') }}', {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error();
            if (badgeLogosInput) badgeLogosInput.value = '';
            renderBadgeLogos([]);
        } catch (err) {
            alert('تعذر مسح الشعارات من الخادم.');
        }
    }

    badgeLogosInput?.addEventListener('change', async (e) => {
        const files = Array.from(e.target.files || []);
        if (files.length === 0) return;

        const formData = new FormData();
        files.forEach(file => formData.append('logos[]', file));

        try {
            const res = await fetch('{{ route('professors.print.logos.upload') }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: formData
            });
            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                alert(firstErr || data.message || 'فشل رفع الشعارات.');
                return;
            }
            renderBadgeLogos(data.logos || []);
        } catch (err) {
            alert('حدث خطأ أثناء رفع الشعارات إلى الخادم.');
        }
    });

    renderBadgeLogos(initialLogos);
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(applyKashidaAndFit);
    }
    window.addEventListener('load', applyKashidaAndFit);

    function selectRoleColor(hex, btn) {
        const input = document.getElementById('badgeRoleColorInput');
        if (input) input.value = hex;
        document.querySelectorAll('.color-swatch').forEach(el => el.classList.remove('active'));
        if (btn) btn.classList.add('active');
        document.querySelectorAll('.js-role-strip').forEach(strip => {
            strip.style.background = hex;
        });
    }

    function confirmMissingUrls() {
        if (missingUrlCount > 0) {
            return confirm(`يوجد ${missingUrlCount} تدريسي بدون رابط باركود (URL). هل تريد المتابعة في الطباعة/التصدير على أي حال؟`);
        }
        return true;
    }

    function handlePrint() {
        if (!confirmMissingUrls()) return;
        window.print();
    }

    async function exportPdf() {
        const wrapper = document.getElementById('sheetWrapper');
        const sheets = wrapper.querySelectorAll('.paper-sheet');
        if (!sheets.length) {
            alert('لا توجد بطاقات لتصديرها.');
            return;
        }
        if (!confirmMissingUrls()) return;
        if (typeof html2pdf === 'undefined') {
            alert('تعذر تحميل مكتبة تصدير PDF (تحقق من الاتصال بالإنترنت). يمكنك استخدام زر "طباعة الآن" ثم اختيار "حفظ كـ PDF".');
            return;
        }
        const btn = document.getElementById('exportPdfBtn');
        const oldText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'جاري تجهيز PDF...';
        wrapper.classList.add('pdf-exporting');
        try {
            const paperParam = '{{ $paperSize }}';
            const format = paperParam === 'a3' ? 'a3' : 'a4';
            const orientation = paperParam === 'a4_landscape' ? 'landscape' : 'portrait';
            const opt = {
                margin: 0,
                filename: `professors-barcodes-${paperParam}.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
                jsPDF: { unit: 'mm', format, orientation },
                pagebreak: { mode: ['css', 'legacy'] }
            };
            await html2pdf().set(opt).from(wrapper).save();
        } catch (err) {
            alert('حدث خطأ أثناء إنشاء ملف PDF. يمكنك استخدام زر "طباعة الآن" ثم الحفظ كـ PDF.');
        } finally {
            wrapper.classList.remove('pdf-exporting');
            btn.disabled = false;
            btn.textContent = oldText;
        }
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
@endpush
