{{-- Params: $action (url), $name (what is being deleted), $label (optional: render as dropdown item / text button) --}}
<form method="POST" action="{{ $action }}" class="d-inline" data-confirm="{{ ucfirst($name) }} will be permanently deleted. This cannot be undone.">
    @csrf
    @method('DELETE')
    @isset($label)
        <button type="submit" class="{{ $class ?? 'dropdown-item text-danger' }}"><i class="bi bi-trash3"></i> {{ $label }}</button>
    @else
        <button type="submit" class="btn btn-icon btn-ghost-danger" title="Delete" aria-label="Delete {{ $name }}"><i class="bi bi-trash3"></i></button>
    @endisset
</form>
