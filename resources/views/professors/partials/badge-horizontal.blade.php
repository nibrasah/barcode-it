@php
    $dim = $badgeSizes[$badgeSize];
    $headerText = $eventName !== '' ? $eventName : config('barcode.college_name');
@endphp
<div class="qr-card-badge tpl-badge_horizontal" style="width:{{ $dim['w'] }}mm;height:{{ $dim['h'] }}mm;">
    @if ($headerText !== '')
        <div class="badge-top-bar">{{ $headerText }}</div>
    @endif
    <div class="badge-logos-bar js-badge-logos"></div>
    <div class="badge-body">
        <div class="badge-info" style="{{ $showQr ? '' : 'align-items:center;text-align:center;' }}">
            <div class="badge-name">
                @if ($prof->abbreviation)
                    <span class="badge-title-small">{{ $prof->abbreviation }}</span>
                @endif
                <span class="badge-name-main">{{ $prof->name }}</span>
            </div>
            @if ($prof->department)
                <div class="badge-dept">{{ $prof->department }}</div>
            @endif
        </div>
        @if ($showQr)
            <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:center;">
                @if ($prof->hasQrUrl())
                    {!! $prof->renderQrSvg('#1e3a8a', $qrSizeMm, 'mm', $eccLevel) !!}
                @else
                    <div class="qr-missing-box" style="width:{{ $qrSizeMm }}mm;height:{{ $qrSizeMm }}mm;">بدون رابط</div>
                @endif
                @if ($qrCenterText !== '')
                    <div class="qr-below-label">{{ $qrCenterText }}</div>
                @endif
            </div>
        @endif
    </div>
    @if ($badgeRole !== '')
        <div class="badge-role-strip js-role-strip" style="background:{{ $badgeRoleColor }};">{{ $badgeRole }}</div>
    @endif
    @if ($eventDetails !== '')
        <div class="badge-footer-details">{{ $eventDetails }}</div>
    @endif
</div>

