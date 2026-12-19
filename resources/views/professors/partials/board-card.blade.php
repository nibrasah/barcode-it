<div class="tpl-word_blue">
    <div class="board-inner-border">
        <div class="inner-frame">
            <svg class="corner-svg tl" viewBox="0 0 28 28" fill="none">
                <path d="M2 24V2H24" stroke="#4472C4" stroke-width="2" stroke-linecap="square"/>
            </svg>
            <svg class="corner-svg tr" viewBox="0 0 28 28" fill="none">
                <path d="M2 24V2H24" stroke="#4472C4" stroke-width="2" stroke-linecap="square"/>
            </svg>
            <svg class="corner-svg bl" viewBox="0 0 28 28" fill="none">
                <path d="M2 24V2H24" stroke="#4472C4" stroke-width="2" stroke-linecap="square"/>
            </svg>
            <svg class="corner-svg br" viewBox="0 0 28 28" fill="none">
                <path d="M2 24V2H24" stroke="#4472C4" stroke-width="2" stroke-linecap="square"/>
            </svg>

            <div class="strip-text" style="{{ $showQr ? '' : 'justify-content:center;text-align:center;' }}">
                <div class="board-prof-name js-kashida-name" data-raw="{{ $prof->full_title }}">{{ $prof->full_title }}</div>
            </div>

            @if ($showQr)
                <div class="strip-qr">
                    @if ($prof->hasQrUrl())
                        {!! $prof->renderQrSvg('#4472C4', $qrSizeMm, 'mm', $eccLevel) !!}
                    @else
                        <div class="qr-missing-box" style="width:{{ $qrSizeMm }}mm;height:{{ $qrSizeMm }}mm;">بدون رابط</div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

