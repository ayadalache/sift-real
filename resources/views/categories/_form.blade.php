@if ($errors->any())
    <div class="rounded-lg border border-clay/30 bg-clay/10 px-3 py-2 text-sm text-clay">
        {{ $errors->first() }}
    </div>
@endif

<div>
    <label class="mb-1 block text-sm font-medium text-slate">Name</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required class="input-field">
</div>

<div>
    <label class="mb-1 block text-sm font-medium text-slate">Color</label>
    <input type="color" name="color" value="{{ old('color', $category->color ?? '#4F7A5C') }}" class="h-10 w-20 rounded border border-mist">
</div>
