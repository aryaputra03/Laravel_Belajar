@php
    $statuses = ['pending' => 'Pending', 'in_progress' => 'Sedang dikerjakan', 'done' => 'Selesai'];
@endphp

<div>
    <label for="title" class="block text-sm">Judul</label>
    <input id="title" name="title" type="text"
           value="{{ old('title', $task->title ?? '') }}"
           class="w-full rounded border px-3 py-2">
    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="description" class="block text-sm">Deskripsi</label>
    <textarea id="description" name="description" rows="4"
              class="w-full rounded border px-3 py-2">{{ old('description', $task->description ?? '') }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="status" class="block text-sm">Status</label>
    <select id="status" name="status" class="w-full rounded border px-3 py-2">
        @foreach ($statuses as $value => $label)
            <option value="{{ $value }}"
                @selected(old('status', $task->status ?? 'pending') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="due_date" class="block text-sm">Tenggat</label>
    <input id="due_date" name="due_date" type="date"
           value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
           class="w-full rounded border px-3 py-2">
    @error('due_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>