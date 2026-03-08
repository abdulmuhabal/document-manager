@php
    /** @var \App\Models\Folder $folder */
    $folder = $node['folder'];
    $children = $node['children'];
    $emoji = $iconMap[$folder->icon] ?? '📁';
    $hex = $colorMap[$folder->color] ?? '#94a3b8';
@endphp

<div style="margin-left: {{ $depth * 16 }}px" class="space-y-2">
    <a href="{{ route('documents.index', ['folder' => $folder->id) }}" data-drop-target="1" data-folder-id="{{ $folder->id }}" data-folder-name="{{ $folder->name }}" data-folder-icon="{{ $emoji }}" data-folder-color="{{ $hex }}" class="directory-drop-target flex items-center justify-between rounded-xl border px-3 py-2 text-sm transition {{ (int) $folderId === $folder->id ? 'bg-cyan-400/25 text-cyan-100 border-cyan-300/40' : 'text-slate-300 hover:bg-white/10 border-white/10' }}" style="border-color: {{ (int) $folderId === $folder->id ? $hex . '80' : 'rgba(255,255,255,0.1)' }};">
        <span class="flex items-center gap-2 truncate">
            <span class="inline-flex h-5 w-5 items-center justify-center rounded" style="background: {{ $hex }}22; color: {{ $hex }};">{{ $emoji }}</span>
            <span class="truncate">{{ $folder->name }}</span>
        </span>
        <span class="rounded-lg bg-white/10 px-2 py-0.5 text-xs">{{ $folder->documents_count }}</span>
    </a>

    <details class="rounded-xl border border-white/10 bg-slate-900/40 px-3 py-2 text-xs text-slate-300">
        <summary class="cursor-pointer font-medium">Manage</summary>
        <div class="mt-2 space-y-2">
            <form action="{{ route('folders.update', $folder) }}" method="POST" class="space-y-2">
                @csrf
                @method('PATCH')
                <input type="text" name="name" value="{{ $folder->name }}" required class="w-full rounded-lg border border-white/15 bg-slate-900/80 px-2 py-1.5 text-xs text-white">
                <select name="parent_id" class="w-full rounded-lg border border-white/15 bg-slate-900/80 px-2 py-1.5 text-xs text-white">
                    <option value="">Root</option>
                    @foreach($folderOptions as $option)
                        @if($option['id'] !== $folder->id)
                            <option value="{{ $option['id'] }}" @selected((int) $folder->parent_id === (int) $option['id'])>
                                {{ str_repeat('— ', $option['depth']) }}{{ $option['name'] }}
                            </option>
                        @endif
                    @endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <select name="icon" class="rounded-lg border border-white/15 bg-slate-900/80 px-2 py-1.5 text-xs text-white">
                        @foreach($iconMap as $key => $label)
                            <option value="{{ $key }}" @selected($folder->icon === $key)>{{ $label }} {{ ucfirst($key) }}</option>
                        @endforeach
                    </select>
                    <select name="color" class="rounded-lg border border-white/15 bg-slate-900/80 px-2 py-1.5 text-xs text-white">
                        @foreach($colorMap as $key => $label)
                            <option value="{{ $key }}" @selected($folder->color === $key)>{{ ucfirst($key) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full rounded-lg bg-cyan-400 px-2 py-1.5 text-xs font-semibold text-slate-950">Save Changes</button>
            </form>
            <form action="{{ route('folders.destroy', $folder) }}" method="POST" onsubmit="return confirm('Delete this directory and all subdirectories? Documents will become unfiled.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full rounded-lg border border-rose-300/40 px-2 py-1.5 text-xs font-semibold text-rose-200">Delete Directory</button>
            </form>
        </div>
    </details>

    @foreach($children as $childNode)
        @include('documents.partials.directory-node', [
            'node' => $childNode,
            'depth' => $depth + 1,
            'folderId' => $folderId,
            'folderOptions' => $folderOptions,
            'iconMap' => $iconMap,
            'colorMap' => $colorMap,
        ])
    @endforeach
</div>
