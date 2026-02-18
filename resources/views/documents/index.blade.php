<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Manager</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6fb; color: #1f2937; }
        .container { max-width: 960px; margin: 2rem auto; background: #fff; padding: 1.5rem; border-radius: 10px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .btn { display: inline-block; padding: .5rem .8rem; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-secondary { background: #374151; color: #fff; }
        .flash { padding: .8rem; border-radius: 6px; margin-bottom: 1rem; background: #dcfce7; color: #166534; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .75rem; border-bottom: 1px solid #e5e7eb; }
        .actions { display: flex; gap: .4rem; }
        form { margin: 0; }
        .pagination { margin-top: 1rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <h1>Documents</h1>
        <a href="{{ route('documents.create') }}" class="btn btn-primary">Upload Document</a>
    </div>

    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Type</th>
            <th>Size</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($documents as $document)
            <tr>
                <td>{{ $document->title }}</td>
                <td>{{ $document->description }}</td>
                <td>{{ $document->mime_type }}</td>
                <td>{{ number_format($document->file_size / 1024, 2) }} KB</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('documents.show', $document) }}" class="btn btn-secondary">Download</a>
                        <a href="{{ route('documents.edit', $document) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('documents.destroy', $document) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No documents found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $documents->links() }}
    </div>
</div>
</body>
</html>
