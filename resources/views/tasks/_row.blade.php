<div class="flex items-center justify-between rounded bg-white p-4 shadow">
    <div>
        <a href="{{ route('tasks.show', $task) }}" class="font-medium hover:underline">
            {{ $task->title }}
        </a>
        <div class="mt-1 text-sm text-gray-500">
            Status: {{ $task->status }}
            @if ($task->due_date)
                · Tenggat: {{ $task->due_date->format('d M Y') }}
            @endif
        </div>
    </div>

    <div class="flex items-center gap-3 text-sm">
        @can('update', $task)
            <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline">Ubah</a>
        @endcan

        @can('delete', $task)
            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                  onsubmit="return confirm('Apakah yakin ingin menghapus?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
            </form>
        @endcan
    </div>
</div>