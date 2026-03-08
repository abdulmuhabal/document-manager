<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
<div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,_rgba(56,189,248,0.16),_transparent_40%),radial-gradient(circle_at_bottom_right,_rgba(52,211,153,0.1),_transparent_35%)]"></div>

<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-[0.2em] text-cyan-300">Documents</p>
            <h1 class="mt-2 text-3xl font-semibold text-white">Edit Document</h1>
        </div>
        <a href="{{ route('documents.index') }}" class="rounded-xl border border-white/20 px-4 py-2 text-sm text-white hover:bg-white/10">Back to Dashboard</a>
    </div>

    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
        <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @php($method = 'PUT')
            @include('documents.form')
        </form>
    </div>
</div>
</body>
</html>
