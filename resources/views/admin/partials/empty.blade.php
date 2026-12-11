{{-- Params: $icon, $title, $text, $action (optional ['url','label']) --}}
<div class="admin-empty">
    <span class="icon-circle mb-3"><i class="bi {{ $icon }}"></i></span>
    <h3 class="h6 mb-1">{{ $title }}</h3>
    <p class="small text-body-secondary mb-3">{{ $text }}</p>
    @if (! empty($action) && ! request()->hasAny(['q', 'type', 'status', 'category', 'role', 'subject']))
        <a href="{{ $action['url'] }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-plus-lg me-1"></i> {{ $action['label'] }}</a>
    @endif
</div>
