{{-- Search + filters bar at the top of a list card.
     Params: $placeholder, $total (paginator total), $noun, $extra (optional view with extra <select>s) --}}
<form method="GET" class="admin-toolbar" role="search">
    <div class="admin-search">
        <i class="bi bi-search"></i>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ $placeholder ?? 'Search' }}" aria-label="Search">
    </div>
    @isset($extra) @include($extra) @endisset
    <button class="btn btn-light" type="submit"><i class="bi bi-funnel me-1"></i> Filter</button>
    @if (request()->hasAny(['q', 'type', 'status', 'category', 'role', 'subject']))
        <a href="{{ url()->current() }}" class="btn btn-link text-body-secondary px-2">Clear</a>
    @endif
    <span class="ms-auto small text-body-secondary text-nowrap">{{ number_format($total) }} {{ str($noun)->plural($total) }}</span>
</form>
