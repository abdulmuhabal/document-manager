@csrf
@if($method === 'PUT')
    @method('PUT')
@endif

<div>
    <label for="title">Title</label><br>
    <input id="title" name="title" type="text" value="{{ old('title', $document->title ?? '') }}" required>
    @error('title')<div style="color:#b91c1c">{{ $message }}</div>@enderror
</div>

<div style="margin-top:.8rem;">
    <label for="description">Description</label><br>
    <textarea id="description" name="description" rows="4">{{ old('description', $document->description ?? '') }}</textarea>
    @error('description')<div style="color:#b91c1c">{{ $message }}</div>@enderror
</div>

<div style="margin-top:.8rem;">
    <label for="file">File {{ $method === 'PUT' ? '(optional)' : '' }}</label><br>
    <input id="file" name="file" type="file" {{ $method === 'POST' ? 'required' : '' }}>
    @error('file')<div style="color:#b91c1c">{{ $message }}</div>@enderror
</div>

<div style="margin-top:1rem;">
    <button type="submit">Save</button>
    <a href="{{ route('documents.index') }}" style="margin-left:.8rem;">Cancel</a>
</div>
