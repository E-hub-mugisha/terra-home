{{-- Sticky save bar. Params: $submit (label), $cancel (url), $meta (optional small text) --}}
<div class="admin-form-actions">
    @isset($meta)<span class="small text-body-secondary me-auto d-none d-md-inline">{{ $meta }}</span>@endisset
    <a href="{{ $cancel }}" class="btn btn-light {{ isset($meta) ? '' : 'ms-auto' }}">Cancel</a>
    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i> {{ $submit }}</button>
</div>
