@php($toasts = array_filter(['success' => session('status'), 'danger' => session('error')]))
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090">
    @foreach ($toasts as $variant => $text)
        <div class="toast admin-toast admin-toast-{{ $variant }} border-0" role="{{ $variant === 'danger' ? 'alert' : 'status' }}" aria-live="polite" data-admin-toast>
            <div class="d-flex align-items-center gap-2 p-3">
                <i class="bi {{ $variant === 'danger' ? 'bi-exclamation-octagon-fill' : 'bi-check-circle-fill' }} fs-5"></i>
                <div class="me-auto">{{ $text }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endforeach
</div>
