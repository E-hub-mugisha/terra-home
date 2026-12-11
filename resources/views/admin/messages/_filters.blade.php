<select name="status" class="form-select w-auto" aria-label="Status">
    <option value="">All messages</option>
    <option value="unread" @selected(request('status') === 'unread')>Unread</option>
    <option value="read" @selected(request('status') === 'read')>Read</option>
</select>
<select name="subject" class="form-select w-auto" aria-label="Subject">
    <option value="">Any subject</option>
    @foreach (config('terra.contact_subjects') as $key => $label)
        <option value="{{ $key }}" @selected(request('subject') === $key)>{{ $label }}</option>
    @endforeach
</select>
