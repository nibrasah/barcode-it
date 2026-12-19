@extends('layouts.app')

@section('title', 'إدارة التدريسيين - نظام اللوحات والبطاقات الأكاديمية')

@push('styles')
<style>
    @font-face {
        font-family: 'Sakkal Majalla';
        src: url('/fonts/majalla.ttf') format('truetype');
        font-weight: 400;
        font-style: normal;
        font-display: swap;
    }
    @font-face {
        font-family: 'Sakkal Majalla';
        src: url('/fonts/majallab.ttf') format('truetype');
        font-weight: 700 800;
        font-style: normal;
        font-display: swap;
    }
    .prof-name-cell {
        font-family: 'Sakkal Majalla', 'Cairo', serif;
        font-size: 1.25rem;
        font-weight: 700;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .stat-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .stat-label { font-size: 0.85rem; color: var(--muted); font-weight: 600; }
    .stat-value { font-size: 1.7rem; font-weight: 800; color: var(--primary-dark); }
    .toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        margin-bottom: 16px;
    }
    .filters-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        flex: 1;
    }
    .table-wrap { overflow-x: auto; }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.92rem;
    }
    th, td {
        padding: 11px 14px;
        border-bottom: 1px solid var(--border);
        text-align: right;
        vertical-align: middle;
    }
    th {
        background: #f8fafc;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
    }
    tr:hover td { background: #f8fafc; }
    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .badge-blue { background: #dbeafe; color: #1e40af; }
    .badge-indigo { background: #e0e7ff; color: #3730a3; }
    .badge-emerald { background: #d1fae5; color: #065f46; }
    .badge-amber { background: #fef3c7; color: #92400e; }
    .url-inline {
        display: flex;
        gap: 6px;
        align-items: center;
        min-width: 240px;
    }
    .url-inline input {
        direction: ltr;
        text-align: left;
        font-size: 0.82rem;
        padding: 6px 9px;
    }
    .qr-missing-thumb {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--danger);
        background: var(--danger-bg);
        border: 1px dashed #fca5a5;
        border-radius: 6px;
        padding: 4px 6px;
        white-space: nowrap;
    }
    .qr-thumb {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 3px;
    }
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 50;
    }
    .modal-backdrop.open { display: flex; }
    .modal-box {
        background: #fff;
        border-radius: 14px;
        width: 100%;
        max-width: 520px;
        padding: 24px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
    }
    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border);
    }
    .modal-title { font-size: 1.15rem; font-weight: 800; margin: 0; }
    .form-grid { display: grid; gap: 14px; }
    .preview-abbr {
        background: #eff6ff;
        border: 1px dashed #93c5fd;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.9rem;
        color: #1e3a8a;
        font-weight: 700;
    }
    .print-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        padding: 12px 18px;
        border-radius: 12px;
        margin-bottom: 16px;
    }
</style>
@endpush

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-label">إجمالي التدريسيين</span>
        <span class="stat-value">{{ $stats['total'] }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">لديهم رابط باركود</span>
        <span class="stat-value" style="color:#059669;">{{ $stats['with_url'] }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">حملة الدكتوراه</span>
        <span class="stat-value">{{ $stats['phd'] }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">حملة الماجستير</span>
        <span class="stat-value">{{ $stats['masters'] }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">حملة البكالوريوس</span>
        <span class="stat-value">{{ $stats['bachelors'] }}</span>
    </div>
</div>

<div class="card toolbar">
    <form method="GET" action="{{ route('professors.index') }}" class="filters-row">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:250px;" placeholder="ابحث بالاسم أو الرابط...">
        <select name="academic_rank" class="form-select" style="max-width:175px;">
            <option value="">كل الدرجات العلمية</option>
            @foreach (\App\Models\Professor::RANKS as $key => $label)
                <option value="{{ $key }}" @selected(request('academic_rank') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="qualification" class="form-select" style="max-width:150px;">
            <option value="">كل التخصصات</option>
            @foreach (\App\Models\Professor::QUALIFICATIONS as $key => $label)
                <option value="{{ $key }}" @selected(request('qualification') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="department" class="form-select" style="max-width:200px;">
            <option value="">كل الأقسام</option>
            @foreach ($departments as $dept)
                <option value="{{ $dept->name }}" @selected(request('department') === $dept->name)>{{ $dept->name }}</option>
            @endforeach
        </select>
        <select name="url_status" class="form-select" style="max-width:155px;">
            <option value="">حالة الرابط (الكل)</option>
            <option value="with_url" @selected(request('url_status') === 'with_url')>لديهم رابط</option>
            <option value="without_url" @selected(request('url_status') === 'without_url')>بدون رابط</option>
        </select>
        <button type="submit" class="btn btn-outline">بحث</button>
        @if (request()->hasAny(['q', 'academic_rank', 'qualification', 'department', 'url_status']))
            <a href="{{ route('professors.index') }}" class="btn btn-outline">إعادة تعيين</a>
        @endif
    </form>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button type="button" class="btn btn-outline" onclick="openDepartmentsModal()">
            إدارة الأقسام ({{ $departments->count() }})
        </button>
        <button type="button" class="btn btn-primary" onclick="openAddModal()">
            + إضافة تدريسي جديد
        </button>
    </div>
</div>

<form id="printSelectedForm" method="GET" action="{{ route('professors.print') }}" class="print-bar">
    <strong style="color:#1e3a8a;">خيارات الطباعة السريعة:</strong>
    <span id="selectedCountBadge" class="badge badge-blue">المحدد: 0</span>
    <select name="template" class="form-select" style="max-width:220px;">
        @foreach (\App\Models\Professor::TEMPLATES as $key => $label)
            <option value="{{ $key }}">{{ $label }}</option>
        @endforeach
    </select>
    <select name="paper_size" class="form-select" style="max-width:130px;">
        <option value="a3">ورق A3</option>
        <option value="a4" selected>ورق A4</option>
    </select>
    <select name="per_page" class="form-select" style="max-width:180px;">
        <option value="1">1 بطاقة في الورقة</option>
        <option value="2">2 بطاقتان في الورقة</option>
        <option value="3">3 بطاقات في الورقة</option>
        <option value="4">4 بطاقات في الورقة</option>
        <option value="5">5 بطاقات في الورقة</option>
        <option value="6" selected>6 بطاقات في الورقة</option>
        <option value="7">7 بطاقات في الورقة</option>
        <option value="8">8 بطاقات في الورقة</option>
    </select>
    <input type="hidden" name="ids" id="selectedIdsInput" value="">
    <button type="submit" class="btn btn-success" onclick="return submitPrintSelected(false)">طباعة المحدد</button>
    <button type="submit" class="btn btn-outline" onclick="return submitPrintSelected(true)">طباعة الكل</button>
</form>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th style="width:40px;"><input type="checkbox" id="selectAllCheckbox"></th>
                <th style="width:50px;">#</th>
                <th>المختصر</th>
                <th>اسم التدريسي</th>
                <th>الدرجة العلمية</th>
                <th>التخصص</th>
                <th>القسم</th>
                <th>رابط الباركود (URL)</th>
                <th>الباركود</th>
                <th style="width:170px;">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($professors as $index => $prof)
                <tr>
                    <td><input type="checkbox" class="prof-checkbox" value="{{ $prof->id }}"></td>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="badge badge-indigo">{{ $prof->abbreviation }}</span></td>
                    <td class="prof-name-cell">{{ $prof->name }}</td>
                    <td>{{ $prof->rank_label }}</td>
                    <td>
                        <span class="badge {{ $prof->qualification === 'phd' ? 'badge-blue' : ($prof->qualification === 'bachelor' ? 'badge-emerald' : 'badge-amber') }}">
                            {{ $prof->qualification_label }}
                        </span>
                    </td>
                    <td>
                        <select class="form-select dept-inline-select"
                                data-id="{{ $prof->id }}"
                                style="min-width:175px;padding:6px 9px;font-size:0.84rem;">
                            <option value="">-- اختر القسم --</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->name }}" @selected($prof->department === $dept->name)>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <div class="url-inline">
                            <input type="url"
                                   class="form-control qr-url-input"
                                   data-id="{{ $prof->id }}"
                                   value="{{ $prof->qr_url }}"
                                   placeholder="https://example.com/profile">
                            <button type="button" class="btn btn-sm btn-primary save-url-btn" data-id="{{ $prof->id }}">حفظ</button>
                        </div>
                    </td>
                    <td>
                        <div class="qr-thumb" id="qr-thumb-{{ $prof->id }}">
                            @if ($prof->hasQrUrl())
                                {!! $prof->renderQrSvg('#3B6CC4', 40) !!}
                            @else
                                <span class="qr-missing-thumb">بدون رابط</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <button type="button"
                                    class="btn btn-sm btn-outline"
                                    onclick='openEditModal(@json($prof))'>تعديل</button>
                            <a href="{{ route('professors.print', ['ids' => $prof->id, 'per_page' => 4]) }}"
                               class="btn btn-sm btn-outline">طباعة</a>
                            <form method="POST" action="{{ route('professors.destroy', $prof) }}"
                                  onsubmit="return confirm('هل أنت متأكد من حذف {{ $prof->full_title }}؟');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center;padding:30px;color:var(--muted);">
                        لا توجد نتائج مطابقة للبحث.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal: Add / Edit Professor --}}
<div id="professorModal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">إضافة تدريسي جديد</h3>
            <button type="button" class="btn btn-sm btn-outline" onclick="closeModal()">إغلاق</button>
        </div>
        <form id="professorForm" method="POST" action="{{ route('professors.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="form-grid">
                <div>
                    <label style="font-weight:700;display:block;margin-bottom:5px;">اسم التدريسي (بدون اللقب)</label>
                    <input type="text" name="name" id="fieldName" class="form-control" placeholder="مثال: أحمد محمد علي" required oninput="updateAbbreviationPreview()">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label style="font-weight:700;display:block;margin-bottom:5px;">الدرجة العلمية</label>
                        <select name="academic_rank" id="fieldRank" class="form-select" onchange="updateAbbreviationPreview()">
                            @foreach (\App\Models\Professor::RANKS as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="font-weight:700;display:block;margin-bottom:5px;">التخصص (الشهادة)</label>
                        <select name="qualification" id="fieldQual" class="form-select" onchange="updateAbbreviationPreview()">
                            @foreach (\App\Models\Professor::QUALIFICATIONS as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="genderFieldWrap" style="display:none;">
                    <label style="font-weight:700;display:block;margin-bottom:5px;">الجنس (يظهر «السيد» للرجل و«السيدة» للمرأة في الطباعة)</label>
                    <select name="gender" id="fieldGender" class="form-select" onchange="updateAbbreviationPreview()">
                        @foreach (\App\Models\Professor::GENDERS as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="preview-abbr">
                    المعاينة المختصرة: <span id="abbrPreviewText">أ.د</span>
                </div>

                <div>
                    <label style="font-weight:700;display:block;margin-bottom:5px;">القسم</label>
                    <select name="department" id="fieldDept" class="form-select">
                        <option value="">-- اختر القسم --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->name }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="font-weight:700;display:block;margin-bottom:5px;">رابط الباركود (URL)</label>
                    <input type="url" name="qr_url" id="fieldUrl" class="form-control" style="direction:ltr;text-align:left;" placeholder="https://example.com/...">
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:6px;">
                    <button type="button" class="btn btn-outline" onclick="closeModal()">إلغاء</button>
                    <button type="submit" class="btn btn-primary" id="modalSubmitBtn">حفظ البيانات</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Manage Departments --}}
<div id="departmentsModal" class="modal-backdrop">
    <div class="modal-box" style="max-width:600px;">
        <div class="modal-header">
            <h3 class="modal-title">إدارة الأقسام</h3>
            <button type="button" class="btn btn-sm btn-outline" onclick="closeDepartmentsModal()">إغلاق</button>
        </div>

        <form method="POST" action="{{ route('departments.store') }}" style="display:flex;gap:8px;margin-bottom:18px;">
            @csrf
            <input type="text" name="name" class="form-control" placeholder="اكتب اسم القسم الجديد..." required>
            <button type="submit" class="btn btn-primary" style="white-space:nowrap;">+ إضافة قسم</button>
        </form>

        <div style="display:flex;flex-direction:column;gap:10px;max-height:55vh;overflow-y:auto;">
            @forelse ($departments as $dept)
                <div style="display:flex;align-items:center;gap:8px;padding:10px;background:#f8fafc;border:1px solid var(--border);border-radius:10px;">
                    <form method="POST" action="{{ route('departments.update', $dept) }}" style="display:flex;align-items:center;gap:8px;flex:1;margin:0;">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $dept->name }}" class="form-control" style="padding:6px 10px;font-size:0.9rem;" required>
                        <span class="badge badge-blue" title="عدد التدريسيين">{{ $departmentCounts[$dept->name] ?? 0 }}</span>
                        <button type="submit" class="btn btn-sm btn-success" style="white-space:nowrap;">حفظ</button>
                    </form>
                    <form method="POST" action="{{ route('departments.destroy', $dept) }}"
                          onsubmit="return confirm('هل أنت متأكد من حذف قسم «{{ $dept->name }}»؟');" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </div>
            @empty
                <div style="text-align:center;color:var(--muted);padding:20px;">لا توجد أقسام مضافة بعد.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('professorModal');
    const form = document.getElementById('professorForm');
    const formMethod = document.getElementById('formMethod');
    const modalTitle = document.getElementById('modalTitle');
    const fieldName = document.getElementById('fieldName');
    const fieldRank = document.getElementById('fieldRank');
    const fieldQual = document.getElementById('fieldQual');
    const fieldGender = document.getElementById('fieldGender');
    const genderFieldWrap = document.getElementById('genderFieldWrap');
    const fieldDept = document.getElementById('fieldDept');
    const fieldUrl = document.getElementById('fieldUrl');

    const abbrMap = {
        'professor:phd': 'أ.د',
        'professor:masters': 'أ.',
        'assistant_professor:phd': 'أ.م.د',
        'assistant_professor:masters': 'أ.م',
        'lecturer:phd': 'م.د',
        'lecturer:masters': 'م.',
        'assistant_lecturer:phd': 'م.م.د',
        'assistant_lecturer:masters': 'م.م',
    };

    function updateAbbreviationPreview() {
        const isBachelor = fieldQual.value === 'bachelor' || fieldRank.value === 'bachelor';
        if (fieldQual.value === 'bachelor' && fieldRank.value !== 'bachelor') {
            fieldRank.value = 'bachelor';
        } else if (fieldRank.value === 'bachelor' && fieldQual.value !== 'bachelor') {
            fieldQual.value = 'bachelor';
        }
        genderFieldWrap.style.display = isBachelor ? 'block' : 'none';

        let abbr = '';
        if (isBachelor) {
            abbr = fieldGender.value === 'female' ? 'السيدة' : 'السيد';
        } else {
            const key = fieldRank.value + ':' + fieldQual.value;
            abbr = abbrMap[key] || '';
        }
        const name = fieldName.value.trim();
        document.getElementById('abbrPreviewText').textContent = (abbr + ' ' + name).trim();
    }

    function openAddModal() {
        modalTitle.textContent = 'إضافة تدريسي جديد';
        form.action = "{{ route('professors.store') }}";
        formMethod.value = 'POST';
        fieldName.value = '';
        fieldRank.value = 'professor';
        fieldQual.value = 'phd';
        fieldGender.value = 'male';
        fieldDept.value = '';
        fieldUrl.value = '';
        updateAbbreviationPreview();
        modal.classList.add('open');
    }

    function openEditModal(prof) {
        modalTitle.textContent = 'تعديل بيانات التدريسي';
        form.action = "{{ url('/professors') }}/" + prof.id;
        formMethod.value = 'PUT';
        fieldName.value = prof.name || '';
        fieldRank.value = prof.academic_rank || 'professor';
        fieldQual.value = prof.qualification || 'phd';
        fieldGender.value = prof.gender || 'male';
        fieldDept.value = prof.department || '';
        fieldUrl.value = prof.qr_url || '';
        updateAbbreviationPreview();
        modal.classList.add('open');
    }

    function closeModal() {
        modal.classList.remove('open');
    }

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    const departmentsModal = document.getElementById('departmentsModal');
    function openDepartmentsModal() {
        departmentsModal.classList.add('open');
    }
    function closeDepartmentsModal() {
        departmentsModal.classList.remove('open');
    }
    departmentsModal.addEventListener('click', (e) => {
        if (e.target === departmentsModal) closeDepartmentsModal();
    });

    // Multi-select checkboxes for printing
    const selectAll = document.getElementById('selectAllCheckbox');
    const checkboxes = document.querySelectorAll('.prof-checkbox');
    const countBadge = document.getElementById('selectedCountBadge');

    function updateSelectedCount() {
        const checked = document.querySelectorAll('.prof-checkbox:checked');
        countBadge.textContent = 'المحدد: ' + checked.length;
    }

    selectAll?.addEventListener('change', () => {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateSelectedCount();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', updateSelectedCount));

    function submitPrintSelected(printAll) {
        const idsInput = document.getElementById('selectedIdsInput');
        if (printAll) {
            idsInput.value = '';
            return true;
        }
        const selected = Array.from(document.querySelectorAll('.prof-checkbox:checked')).map(cb => cb.value);
        if (selected.length === 0) {
            alert('يرجى تحديد تدريسي واحد على الأقل أو الضغط على "طباعة الكل".');
            return false;
        }
        idsInput.value = selected.join(',');
        return true;
    }

    // Inline AJAX save for Department
    document.querySelectorAll('.dept-inline-select').forEach(select => {
        select.addEventListener('change', async () => {
            const id = select.dataset.id;
            select.disabled = true;
            try {
                const res = await fetch(`{{ url('/professors') }}/${id}/department`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ department: select.value || null })
                });
                if (!res.ok) {
                    alert('حدث خطأ أثناء حفظ القسم');
                } else {
                    select.style.borderColor = '#059669';
                    select.style.backgroundColor = '#ecfdf5';
                    setTimeout(() => {
                        select.style.borderColor = '';
                        select.style.backgroundColor = '';
                    }, 1200);
                }
            } catch (err) {
                alert('حدث خطأ أثناء حفظ القسم');
            } finally {
                select.disabled = false;
            }
        });
    });

    // Inline AJAX save for QR URL
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    document.querySelectorAll('.save-url-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const input = document.querySelector(`.qr-url-input[data-id="${id}"]`);
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.textContent = '...';

            try {
                const res = await fetch(`{{ url('/professors') }}/${id}/url`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ qr_url: input.value.trim() || null })
                });
                const data = await res.json();
                if (!res.ok) {
                    alert(data.message || 'يرجى التحقق من صحة الرابط');
                } else {
                    document.getElementById(`qr-thumb-${id}`).innerHTML = data.qr_svg;
                    btn.textContent = 'تم ✓';
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');
                    setTimeout(() => {
                        btn.textContent = originalText;
                        btn.classList.remove('btn-success');
                        btn.classList.add('btn-primary');
                    }, 1500);
                }
            } catch (err) {
                alert('حدث خطأ أثناء الحفظ');
            } finally {
                btn.disabled = false;
                if (btn.textContent === '...') btn.textContent = originalText;
            }
        });
    });
</script>
@endpush

