<select name="role" class="form-select w-auto" aria-label="Role">
    <option value="">All roles</option>
    <option value="admin" @selected(request('role') === 'admin')>Admins</option>
</select>
