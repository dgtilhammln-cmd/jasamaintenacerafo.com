@if ($paginator->hasPages())
<nav aria-label="Navigasi Halaman" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.85rem;margin-top:2rem;max-width:100%;">

    {{-- Info hasil --}}
    <div style="font-size:0.8125rem;color:#64748B;">
        Menampilkan
        <strong style="color:#0F172A;font-weight:600;">{{ $paginator->firstItem() }}</strong>
        –
        <strong style="color:#0F172A;font-weight:600;">{{ $paginator->lastItem() }}</strong>
        dari
        <strong style="color:#0F172A;font-weight:600;">{{ $paginator->total() }}</strong>
        data
    </div>

    {{-- Tombol Halaman --}}
    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:0.35rem;max-width:100%;">

        {{-- Prev --}}
        @if ($paginator->onFirstPage())
            <span style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.45rem 0.85rem;border:1px solid #E2E8F0;background:#F8FAFC;color:#94A3B8;font-size:0.8125rem;font-weight:500;cursor:not-allowed;user-select:none;">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                Prev
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.45rem 0.85rem;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F172A;font-size:0.8125rem;font-weight:600;text-decoration:none;transition:all 0.2s;">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                Prev
            </a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="display:inline-flex;align-items:center;justify-content:center;width:2rem;height:2rem;color:#64748B;font-size:0.8125rem;">…</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="display:inline-flex;align-items:center;justify-content:center;min-width:2rem;height:2rem;padding:0 0.4rem;background:#DC2626;color:#FFFFFF;font-size:0.8125rem;font-weight:600;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="display:inline-flex;align-items:center;justify-content:center;min-width:2rem;height:2rem;padding:0 0.4rem;border:1px solid #E2E8F0;background:#FFFFFF;color:#334155;font-size:0.8125rem;font-weight:500;text-decoration:none;transition:all 0.2s;">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.45rem 0.85rem;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F172A;font-size:0.8125rem;font-weight:600;text-decoration:none;transition:all 0.2s;">
                Next
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        @else
            <span style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.45rem 0.85rem;border:1px solid #E2E8F0;background:#F8FAFC;color:#94A3B8;font-size:0.8125rem;font-weight:500;cursor:not-allowed;user-select:none;">
                Next
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            </span>
        @endif

    </div>
</nav>
@endif
