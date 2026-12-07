@if ($paginator->hasPages())
    <nav aria-label="Pagination Navigation" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div style="font-size:12px;color:#667085;">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </div>

        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
            @if ($paginator->onFirstPage())
                <span style="padding:7px 12px;border-radius:6px;background:#eef1f6;color:#98a2b3;font-size:12px;">&laquo; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="padding:7px 12px;border-radius:6px;background:#092c5c;color:#fff;text-decoration:none;font-size:12px;">&laquo; Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span style="padding:7px 10px;font-size:12px;color:#667085;">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span style="padding:7px 12px;border-radius:6px;background:#0875c9;color:#fff;font-size:12px;font-weight:600;">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" style="padding:7px 12px;border-radius:6px;background:#eef1f6;color:#092c5c;text-decoration:none;font-size:12px;">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="padding:7px 12px;border-radius:6px;background:#092c5c;color:#fff;text-decoration:none;font-size:12px;">Berikutnya &raquo;</a>
            @else
                <span style="padding:7px 12px;border-radius:6px;background:#eef1f6;color:#98a2b3;font-size:12px;">Berikutnya &raquo;</span>
            @endif
        </div>
    </nav>
@endif
