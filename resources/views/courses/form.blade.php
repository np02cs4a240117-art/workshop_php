<div class="field">
    <label for="name">Course Name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $course->name ?? '') }}" required>
</div>
<div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', $course->description ?? '') }}</textarea>
</div>
<div class="field">
    <label for="duration">Duration (weeks)</label>
    <input id="duration" name="duration" type="number" min="1" value="{{ old('duration', $course->duration ?? '') }}" required>
</div>
<div class="field">
    <label for="fee">Fee</label>
    <input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee', $course->fee ?? '') }}" required>
</div>
<div class="field">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty" required>
        @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
            <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty ?? '') === $difficulty)>{{ $difficulty }}</option>
        @endforeach
    </select>
</div>
<div class="field">
    <label><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $course->is_active ?? true)) style="width:auto"> Course is active</label>
</div>
