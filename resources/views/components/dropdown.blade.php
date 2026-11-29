@props(['align' => 'right'])

<div class="dropdown">
    <button class="btn btn-link nav-link dropdown-toggle text-white text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{ $trigger }}
    </button>
    <ul class="dropdown-menu {{ $align === 'right' ? 'dropdown-menu-end' : '' }} shadow-sm">
        {{ $content }}
    </ul>
</div>
