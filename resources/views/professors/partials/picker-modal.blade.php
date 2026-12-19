<div id="pickerModal" class="picker-backdrop no-print">
    <div class="picker-modal">
        <div class="picker-header">
            <div>
                <h3 style="margin:0;font-size:1.1rem;font-weight:800;">اختيار وإضافة التدريسيين في الورقة</h3>
                <span style="font-size:0.82rem;color:var(--muted);">اختر أي عدد من التدريسيين وسيتم توزيعهم تلقائياً على الصفحات ({{ $effectivePerPage }} في الورقة)</span>
            </div>
            <button type="button" class="btn btn-sm btn-outline" onclick="closePickerModal()">إغلاق</button>
        </div>

        <div class="picker-body">
            <div class="picker-col">
                <div class="picker-col-head">
                    <span>جميع التدريسيين ({{ $allProfessors->count() }})</span>
                    <input type="text" id="pickerSearch" class="form-control" style="max-width:210px;padding:5px 9px;font-size:0.82rem;" placeholder="ابحث بالاسم..." oninput="renderPickerLists()">
                </div>
                <div class="picker-list" id="availableList"></div>
            </div>

            <div class="picker-col">
                <div class="picker-col-head">
                    <span>المختارون: <strong id="reservedCountLabel" style="color:var(--primary);">0</strong></span>
                    <button type="button" class="btn btn-sm btn-danger" onclick="clearReserved()">مسح الكل</button>
                </div>
                <div class="picker-list" id="reservedList"></div>
            </div>
        </div>

        <div class="picker-footer">
            <div style="font-size:0.85rem;color:#475569;" id="pickerStatusHint"></div>
            <div style="display:flex;gap:8px;">
                <button type="button" class="btn btn-outline" onclick="closePickerModal()">إلغاء</button>
                <button type="button" class="btn btn-primary" onclick="applyReservedToSheet()">اعتماد في الورقة</button>
            </div>
        </div>
    </div>
</div>

