@props(['name', 'show' => false, 'maxWidth' => 'lg'])

@php
    $size = ['sm' => 'modal-sm', 'md' => '', 'lg' => 'modal-lg', 'xl' => 'modal-xl', '2xl' => 'modal-xl'][$maxWidth] ?? '';
@endphp

<div class="modal fade" id="{{ $name }}" tabindex="-1" aria-hidden="true" @if($show) data-show-on-load @endif>
    <div class="modal-dialog modal-dialog-centered {{ $size }}">
        <div class="modal-content border-0 shadow">
            {{ $slot }}
        </div>
    </div>
</div>
