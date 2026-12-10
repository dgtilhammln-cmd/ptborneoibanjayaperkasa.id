@php
    $currentStatus = old('status', isset($blog) ? $blog->status : 'published');
    $publishedAtVal = old('published_at', (isset($blog) && $blog->published_at) ? $blog->published_at->format('Y-m-d\TH:i') : '');
    $statuses = [
        'published' => [
            'label' => 'Publikasikan',
            'desc'  => 'Langsung tampil di halaman depan',
            'dot'   => 'var(--accent-green)',
            'bg'    => 'var(--accent-green-soft)',
            'border'=> 'rgba(34,197,94,.28)',
            'color' => 'var(--accent-green)',
        ],
        'draft' => [
            'label' => 'Simpan Draft',
            'desc'  => 'Tersimpan, belum dipublikasikan',
            'dot'   => '#eab308',
            'bg'    => '#fefce8',
            'border'=> 'rgba(202,138,4,.25)',
            'color' => '#eab308',
        ],
        'archived' => [
            'label' => 'Arsipkan',
            'desc'  => 'Disembunyikan dari publik, tersimpan di arsip',
            'dot'   => '#64748b',
            'bg'    => '#f1f5f9',
            'border'=> 'rgba(100,116,139,.3)',
            'color' => '#475569',
        ],
    ];
@endphp

<div class="card-lux" style="margin-bottom:0;">
    <div class="card-head">
        <div class="icon-wrap" style="background:var(--accent-green-soft);color:var(--accent-green);"><i class="mdi mdi-eye-outline"></i></div>
        <h3>Status Publikasi</h3>
    </div>
    <div class="card-body">
        <div class="status-card">
            @foreach($statuses as $val => $cfg)
                @php $isActive = ($currentStatus === $val); @endphp
                <label class="status-option status-opt {{ $isActive ? 'is-active' : '' }}"
                       id="opt-{{ $val }}"
                       for="radio-{{ $val }}"
                       data-status="{{ $val }}"
                       style="{{ $isActive ? "background:{$cfg['bg']};border-color:{$cfg['border']};" : '' }}">
                    <input type="radio"
                           name="status"
                           value="{{ $val }}"
                           id="radio-{{ $val }}"
                           {{ $isActive ? 'checked' : '' }}
                           style="position:absolute;opacity:0;pointer-events:none;">
                    <div class="s-dot" style="background:{{ $cfg['dot'] }};"></div>
                    <div>
                        <div class="s-label">{{ $cfg['label'] }}</div>
                        <div class="s-desc">{{ $cfg['desc'] }}</div>
                    </div>
                    <span class="s-check-icon" style="margin-left:auto;">
                        @if($isActive)
                        <svg id="icon-{{ $val }}" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="{{ $cfg['color'] }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        @else
                        <svg id="icon-{{ $val }}" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>
                        @endif
                    </span>
                </label>
            @endforeach
        </div>
        @error('status')<span class="err-msg" style="margin-top:6px;"><i class="mdi mdi-alert-circle-outline"></i> {{ $message }}</span>@enderror

        <div style="margin-top:.9rem;padding:.8rem;background:var(--accent-soft);border-radius:var(--r-xs);border:1px solid rgba(59,110,248,.15);">
            <label for="published_at" style="font-size:.7rem;font-weight:700;color:var(--accent);text-transform:uppercase;letter-spacing:.5px;display:flex;align-items:center;gap:6px;margin-bottom:6px;">
                <i class="mdi mdi-calendar-clock"></i> Jadwalkan Terbit (opsional)
            </label>
            <input type="datetime-local" id="published_at" name="published_at" value="{{ $publishedAtVal }}" class="fi" style="font-size:.78rem;padding:8px 10px;background:#fff;">
        </div>
    </div>
</div>
