{{-- Params: $title, $subtitle (optional), $actions (optional: list of ['url','label','icon','variant']) --}}
<div class="admin-page-header">
    <div class="min-w-0">
        <h1 class="admin-page-title">{{ $title }}</h1>
        @isset($subtitle)<p class="admin-page-subtitle">{{ $subtitle }}</p>@endisset
    </div>
    @if (! empty($actions))
        <div class="d-flex flex-wrap gap-2 ms-md-auto">
            @foreach ($actions as $action)
                <a href="{{ $action['url'] }}" class="btn btn-{{ $action['variant'] ?? 'primary' }}" @isset($action['target']) target="{{ $action['target'] }}" rel="noopener" @endisset>
                    @isset($action['icon'])<i class="bi {{ $action['icon'] }} me-1"></i>@endisset {{ $action['label'] }}
                </a>
            @endforeach
        </div>
    @endif
</div>
