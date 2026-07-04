@if ($errors->any())
    <div class="rounded-lg border border-clay/30 bg-clay/10 px-3 py-2 text-sm text-clay">
        <ul class="list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label class="mb-1 block text-sm font-medium text-slate">Title</label>
    <input type="text" name="title" value="{{ old('title', $task->title ?? '') }}" required class="input-field">
</div>

<div>
    <label class="mb-1 block text-sm font-medium text-slate">Description</label>
    <textarea name="description" rows="3" class="input-field">{{ old('description', $task->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="mb-1 block text-sm font-medium text-slate">Due date</label>
        <input type="date" name="due_date" value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}" class="input-field">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate">Priority</label>
        <select name="priority" class="input-field">
            @foreach (['low', 'medium', 'high'] as $level)
                <option value="{{ $level }}" {{ old('priority', $task->priority ?? 'medium') === $level ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label class="mb-1 block text-sm font-medium text-slate">Category</label>
    <select name="category_id" class="input-field">
        <option value="">None</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id', $task->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
        @endforeach
    </select>
</div>
