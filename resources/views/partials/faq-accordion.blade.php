{{-- Params: $faqs (Faq models), $id (unique accordion id), $openFirst (bool) --}}
@php($openFirst = $openFirst ?? true)
<div class="accordion terra-accordion" id="{{ $id }}">
    @foreach ($faqs as $i => $faq)
        @php($open = $openFirst && $loop->first)
        <div class="accordion-item">
            <h3 class="accordion-header">
                <button class="accordion-button {{ $open ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                        data-bs-target="#{{ $id }}-{{ $i }}" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $id }}-{{ $i }}">
                    {{ $faq->question }}
                </button>
            </h3>
            <div id="{{ $id }}-{{ $i }}" class="accordion-collapse collapse {{ $open ? 'show' : '' }}" data-bs-parent="#{{ $id }}">
                <div class="accordion-body">{{ $faq->answer }}</div>
            </div>
        </div>
    @endforeach
</div>
