{{-- Params: $name (file input), $label, $current (url or null), $removeName, $help, $wide (bool: 16:9 preview) --}}
<div class="mb-3" data-image-field>
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <label for="{{ $name }}" class="admin-dropzone {{ ($wide ?? false) ? 'admin-dropzone-wide' : '' }} {{ $current ? 'has-image' : '' }} @error($name) is-invalid @enderror">
        <img src="{{ $current }}" alt="" data-preview @unless ($current) hidden @endunless>
        <span class="admin-dropzone-hint" data-hint>
            <i class="bi bi-cloud-arrow-up"></i>
            <span><strong>Click to upload</strong> or drag an image here</span>
        </span>
    </label>
    <input type="file" name="{{ $name }}" id="{{ $name }}" accept="image/png,image/jpeg,image/webp" class="visually-hidden" data-input>
    <div class="d-flex align-items-center gap-3 mt-2">
        <div class="form-text m-0 me-auto">{{ $help ?? 'JPG, PNG or WebP, up to 2 MB.' }}</div>
        @if ($current)
            <div class="form-check m-0">
                <input class="form-check-input" type="checkbox" name="{{ $removeName }}" value="1" id="{{ $removeName }}" data-remove>
                <label class="form-check-label small" for="{{ $removeName }}">Remove</label>
            </div>
        @endif
    </div>
    <x-input-error :messages="$errors->get($name)" />
</div>
