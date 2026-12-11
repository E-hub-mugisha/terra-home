<select name="category" class="form-select w-auto" aria-label="Category">
    <option value="">All categories</option>
    @foreach ($categories as $key => $category)
        <option value="{{ $key }}" @selected(request('category') === $key)>{{ $category['title'] }}</option>
    @endforeach
</select>
