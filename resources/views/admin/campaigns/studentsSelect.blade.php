<div class="form-group">
    <div class="user-select-wrapper">
        <div class="user-search-box">
            <input type="text" id="userSearch" class="user-search-input" placeholder="Search users by name or email...">
        </div>
        <div class="user-list" id="userList">
            @foreach($users as $userdata)
            <label class="user-item {{ in_array($userdata->user->id, old('user_ids', [])) ? 'selected' : '' }}"
                    data-name="{{ strtolower($userdata->full_name) }}"
                    data-email="{{ strtolower($userdata->user->email) }}">
                <input type="checkbox" name="user_ids[]" value="{{ $userdata->id }}"
                        {{ in_array($userdata->id, old('user_ids', [])) ? 'checked' : '' }}>
                <div style="flex:1;min-width:0;">
                    <div class="user-item-name">{{ $userdata->full_name }}</div>
                    <div class="user-item-email">{{ $userdata->user->email }}</div>
                </div>
            </label>
            @endforeach
        </div>
        <div class="select-actions">
            <button type="button" class="select-action-btn" id="selectAll">Select All</button>
            <span style="color:#d1d5db;">|</span>
            <button type="button" class="select-action-btn" id="deselectAll">Deselect All</button>
        </div>
    </div>
    @error('user_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>