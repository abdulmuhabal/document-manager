@csrf
@if($method === 'PUT')
    @method('PUT')
@endif

<div>
    <label for="title" class="mb-1 block text-sm font-medium text-slate-200">Title</label>
    <input
        id="title"
        name="title"
        type="text"
        value="{{ old('title', $document->title ?? '') }}"
        required
        class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-3 py-2.5 text-sm text-white outline-none ring-cyan-400/50 transition focus:ring"
    >
    @error('title')
        <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="folder_id" class="mb-1 block text-sm font-medium text-slate-200">Folder</label>
    <select
        id="folder_id"
        name="folder_id"
        class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-3 py-2.5 text-sm text-white outline-none ring-cyan-400/50 transition focus:ring"
    >
        <option value="">Unfiled</option>
        @foreach($folderOptions as $folder)
            <option value="{{ $folder['id'] }}" @selected((string) old('folder_id', $document->folder_id ?? '') === (string) $folder['id'])>
                {{ str_repeat('— ', $folder['depth']) }}{{ $folder['name'] }}
            </option>
        @endforeach
    </select>
    @error('folder_id')
        <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="mb-1 block text-sm font-medium text-slate-200">Description</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-3 py-2.5 text-sm text-white outline-none ring-cyan-400/50 transition focus:ring"
    >{{ old('description', $document->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="file" class="mb-1 block text-sm font-medium text-slate-200">File {{ $method === 'PUT' ? '(optional)' : '' }}</label>
    <input
        id="file"
        name="file"
        type="file"
        {{ $method === 'POST' ? 'required' : '' }}
        class="w-full rounded-xl border border-white/15 bg-slate-900/70 px-3 py-2 text-sm text-slate-200 file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-slate-950"
    >
    @error('file')
        <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-wrap gap-3 pt-2">
    <button type="submit" class="rounded-xl bg-cyan-400 px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">
        {{ $method === 'POST' ? 'Save Document' : 'Update Document' }}
    </button>
    <a href="{{ route('documents.index') }}" class="rounded-xl border border-white/20 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-white/10">
        Cancel
    </a>
</div>
