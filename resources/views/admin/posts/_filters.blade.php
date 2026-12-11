@if (request('type'))<input type="hidden" name="type" value="{{ request('type') }}">@endif
<select name="status" class="form-select w-auto" aria-label="Status">
    <option value="">Any status</option>
    @foreach (['published' => 'Published', 'scheduled' => 'Scheduled', 'draft' => 'Draft'] as $key => $label)
        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
    @endforeach
</select>
