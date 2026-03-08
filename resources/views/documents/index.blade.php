<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-900 text-slate-100">
@php
    $iconMap = [
        'folder' => '📁',
        'briefcase' => '💼',
        'image' => '🖼️',
        'book' => '📚',
        'lock' => '🔒',
        'archive' => '🗃️',
    ];

    $colorMap = [
        'sky' => '#38bdf8',
        'emerald' => '#34d399',
        'amber' => '#fbbf24',
        'rose' => '#fb7185',
        'violet' => '#a78bfa',
        'slate' => '#94a3b8',
    ];
@endphp
<div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(14,165,233,0.18),_transparent_50%),radial-gradient(circle_at_bottom_left,_rgba(34,197,94,0.12),_transparent_45%)]"></div>

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="rounded-[2rem] border border-white/10 bg-slate-950/75 p-4 shadow-2xl shadow-cyan-950/30 backdrop-blur md:p-8">
        <header class="mb-8 rounded-3xl border border-white/10 bg-white/5 p-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-cyan-300/90">Document Manager</p>
                    <h1 class="mt-2 text-3xl font-semibold text-white">Your files, organized and searchable</h1>
                    <p class="mt-1 text-sm text-slate-300">Signed in as {{ auth()->user()->name }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('documents.create') }}" class="inline-flex items-center rounded-xl bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-cyan-300">Upload Document</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-xl border border-white/20 px-4 py-2 text-sm font-medium text-white transition hover:border-white/40 hover:bg-white/10">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-300/30 bg-emerald-300/10 px-4 py-3 text-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        <section class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <article class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-widest text-slate-400">Total Documents</p>
                <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($totalDocuments) }}</p>
            </article>
            <article class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-widest text-slate-400">Storage Used</p>
                <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($totalBytes / 1048576, 2) }} MB</p>
            </article>
            <article class="rounded-2xl border border-white/10 bg-white/5 p-5 sm:col-span-2 lg:col-span-1">
                <p class="text-xs uppercase tracking-widest text-slate-400">Directories</p>
                <p class="mt-2 text-3xl font-semibold text-white">{{ number_format(count($folderOptions)) }}</p>
            </article>
        </section>

        <div class="grid gap-6 lg:grid-cols-[340px_1fr]">
            <aside class="space-y-6">
                <section class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <h2 class="text-sm font-semibold uppercase tracking-widest text-slate-300">Directory List</h2>
                    <p class="mt-1 text-xs text-slate-400">Drag a document row and drop it on a directory.</p>
                    <div class="mt-4 max-h-[26rem] space-y-2 overflow-y-auto pr-1">
                        <a href="{{ route('documents.index') }}" data-drop-target="1" data-folder-id="" data-folder-name="Unfiled" data-folder-icon="📁" data-folder-color="#94a3b8" class="directory-drop-target flex items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ $folderId ? 'text-slate-300 hover:bg-white/10' : 'bg-white/15 text-white' }}">
                            <span>All Documents</span>
                            <span class="rounded-lg bg-white/10 px-2 py-0.5 text-xs">{{ number_format($totalDocuments) }}</span>
                        </a>

                        @if($folderTree === [])
                            <p class="rounded-xl border border-dashed border-white/15 px-3 py-4 text-sm text-slate-400">No directories yet.</p>
                        @else
                            @foreach($folderTree as $node)
                                @include('documents.partials.directory-node', [
                                    'node' => $node,
                                    'depth' => 0,
                                    'folderId' => $folderId,
                                    'folderOptions' => $folderOptions,
                                    'iconMap' => $iconMap,
                                    'colorMap' => $colorMap,
                                ])
                            @endforeach
                        @endif
                    </div>
                </section>

                <section class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <h2 class="text-sm font-semibold uppercase tracking-widest text-slate-300">Create Directory</h2>
                    <form action="{{ route('folders.store') }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <div>
                            <label for="folder_name" class="mb-1 block text-sm text-slate-300">Directory name</label>
                            <input id="folder_name" type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-3 py-2 text-sm text-white outline-none ring-cyan-400/50 transition focus:ring">
                        </div>
                        <div>
                            <label for="parent_id" class="mb-1 block text-sm text-slate-300">Parent directory</label>
                            <select id="parent_id" name="parent_id" class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-3 py-2 text-sm text-white outline-none ring-cyan-400/50 transition focus:ring">
                                <option value="">Root</option>
                                @foreach($folderOptions as $folder)
                                    <option value="{{ $folder['id'] }}" @selected((string) old('parent_id') === (string) $folder['id'])>
                                        {{ str_repeat('— ', $folder['depth']) }}{{ $folder['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="icon" class="mb-1 block text-sm text-slate-300">Icon</label>
                                <select id="icon" name="icon" class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-3 py-2 text-sm text-white outline-none ring-cyan-400/50 transition focus:ring">
                                    @foreach($iconMap as $key => $label)
                                        <option value="{{ $key }}" @selected(old('icon', 'folder') === $key)>{{ $label }} {{ ucfirst($key) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="color" class="mb-1 block text-sm text-slate-300">Color</label>
                                <select id="color" name="color" class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-3 py-2 text-sm text-white outline-none ring-cyan-400/50 transition focus:ring">
                                    @foreach($colorMap as $key => $hex)
                                        <option value="{{ $key }}" @selected(old('color', 'sky') === $key)>{{ ucfirst($key) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @error('name')<p class="text-xs text-rose-300">{{ $message }}</p>@enderror
                        @error('parent_id')<p class="text-xs text-rose-300">{{ $message }}</p>@enderror
                        @error('icon')<p class="text-xs text-rose-300">{{ $message }}</p>@enderror
                        @error('color')<p class="text-xs text-rose-300">{{ $message }}</p>@enderror
                        <button type="submit" class="w-full rounded-xl bg-emerald-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">Add Directory</button>
                    </form>
                </section>
            </aside>

            <section class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-semibold text-white">Documents</h2>
                        <p class="text-sm text-slate-300">
                            @if($currentFolder)
                                Showing documents in <span class="font-medium text-cyan-200">{{ $currentFolder->name }}</span> and its subdirectories
                            @else
                                Showing all uploaded documents
                            @endif
                        </p>
                    </div>
                    @if($currentFolder)
                        <a href="{{ route('documents.index') }}" class="rounded-xl border border-white/20 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-slate-200 hover:bg-white/10">Clear Filter</a>
                    @endif
                </div>

                <div class="overflow-x-auto rounded-xl border border-white/10">
                    <table class="min-w-full divide-y divide-white/10 text-sm">
                        <thead class="bg-white/5 text-left text-xs uppercase tracking-wider text-slate-300">
                        <tr>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Directory</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Size</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10 bg-slate-950/40">
                        @forelse ($documents as $document)
                            @php
                                $docColor = $colorMap[$document->folder?->color ?? 'slate'] ?? '#94a3b8';
                                $docIcon = $iconMap[$document->folder?->icon ?? 'folder'] ?? '📁';
                            @endphp
                            <tr class="document-row hover:bg-white/5" draggable="true" data-drag-document="1" data-document-id="{{ $document->id }}">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-white">{{ $document->title }}</p>
                                    @if($document->description)
                                        <p class="mt-1 max-w-md truncate text-xs text-slate-400">{{ $document->description }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-300">
                                    <span class="doc-folder-pill inline-flex items-center gap-1 rounded-full border px-2 py-1 text-xs" style="border-color: {{ $docColor }}55; color: {{ $docColor }};">
                                        <span>{{ $docIcon }}</span>{{ $document->folder?->name ?? 'Unfiled' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-300">{{ $document->mime_type }}</td>
                                <td class="px-4 py-3 text-slate-300">{{ number_format($document->file_size / 1024, 2) }} KB</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('documents.show', $document) }}" class="rounded-lg border border-cyan-300/50 px-3 py-1.5 text-xs font-semibold text-cyan-200 hover:bg-cyan-400/10">Download</a>
                                        <a href="{{ route('documents.edit', $document) }}" class="rounded-lg border border-white/20 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/10">Edit</a>
                                        <form action="{{ route('documents.destroy', $document) }}" method="POST" onsubmit="return confirm('Delete this document?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-300/40 px-3 py-1.5 text-xs font-semibold text-rose-200 hover:bg-rose-400/10">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-400">No documents found yet. Upload your first file to get started.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $documents->links() }}</div>
                <p id="dnd-status" class="mt-3 text-xs text-slate-400"></p>
            </section>
        </div>
    </div>
</div>
<script>
    (() => {
        const dropTargets = document.querySelectorAll('[data-drop-target="1"]');
        const rows = document.querySelectorAll('[data-drag-document="1"]');
        const status = document.getElementById('dnd-status');
        const csrfToken = '{{ csrf_token() }}';
        const moveRouteTemplate = @json(route('documents.move', ['document' => '__DOCUMENT_ID__']));
        const activeFolderScopeIds = @json($folderIds);
        let draggingId = null;

        const setStatus = (text, isError = false) => {
            if (!status) {
                return;
            }

            status.textContent = text;
            status.classList.toggle('text-rose-300', isError);
            status.classList.toggle('text-emerald-300', !isError);
        };

        rows.forEach((row) => {
            row.addEventListener('dragstart', (event) => {
                draggingId = row.dataset.documentId;
                event.dataTransfer?.setData('text/plain', draggingId ?? '');
                event.dataTransfer.effectAllowed = 'move';
                row.classList.add('opacity-50');
                setStatus('Drop the document into a directory.');
            });

            row.addEventListener('dragend', () => {
                row.classList.remove('opacity-50');
                draggingId = null;
                dropTargets.forEach((target) => target.classList.remove('ring-2', 'ring-cyan-300', 'bg-cyan-400/10'));
            });
        });

        dropTargets.forEach((target) => {
            target.addEventListener('dragover', (event) => {
                event.preventDefault();
                target.classList.add('ring-2', 'ring-cyan-300', 'bg-cyan-400/10');
            });

            target.addEventListener('dragleave', () => {
                target.classList.remove('ring-2', 'ring-cyan-300', 'bg-cyan-400/10');
            });

            target.addEventListener('drop', async (event) => {
                event.preventDefault();
                target.classList.remove('ring-2', 'ring-cyan-300', 'bg-cyan-400/10');

                const documentId = draggingId ?? event.dataTransfer?.getData('text/plain');
                const folderId = target.dataset.folderId ?? '';
                const folderName = target.dataset.folderName ?? 'Unfiled';
                const folderIcon = target.dataset.folderIcon ?? '📁';
                const folderColor = target.dataset.folderColor ?? '#94a3b8';

                if (!documentId) {
                    return;
                }

                const route = moveRouteTemplate.replace('__DOCUMENT_ID__', documentId);

                try {
                    const response = await fetch(route, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({
                            folder_id: folderId === '' ? null : Number(folderId),
                        }),
                    });

                    if (!response.ok) {
                        throw new Error('Failed to move document');
                    }

                    const row = document.querySelector(`[data-document-id="${documentId}"]`);
                    const pill = row?.querySelector('.doc-folder-pill');

                    if (pill) {
                        pill.style.borderColor = `${folderColor}55`;
                        pill.style.color = folderColor;
                        pill.innerHTML = `<span>${folderIcon}</span>${folderName}`;
                    }

                    if (activeFolderScopeIds.length > 0) {
                        const numericFolderId = folderId === '' ? null : Number(folderId);
                        const inScope = numericFolderId !== null && activeFolderScopeIds.includes(numericFolderId);

                        if (!inScope && row) {
                            row.remove();

                            const remaining = document.querySelectorAll('[data-drag-document="1"]');
                            if (remaining.length === 0) {
                                const tbody = document.querySelector('tbody');
                                if (tbody) {
                                    tbody.innerHTML = `<tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-400">No documents found in this directory.</td></tr>`;
                                }
                            }
                        }
                    }

                    setStatus('Document moved successfully.');
                } catch (_error) {
                    setStatus('Could not move document. Please try again.', true);
                }
            });
        });
    })();
</script>
</body>
</html>
