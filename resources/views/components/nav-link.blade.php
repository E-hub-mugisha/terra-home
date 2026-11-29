@props(['active'])

<a {{ $attributes->class(['nav-link', 'active' => $active ?? false]) }} @if($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>
