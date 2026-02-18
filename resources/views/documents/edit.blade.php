<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Document</title>
    <style>body{font-family:Arial,sans-serif;margin:2rem;background:#f4f6fb}.card{max-width:760px;margin:auto;background:#fff;padding:1.5rem;border-radius:10px}input,textarea{width:100%;padding:.5rem;box-sizing:border-box}</style>
</head>
<body>
<div class="card">
    <h1>Edit Document</h1>
    <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data">
        @php($method = 'PUT')
        @include('documents.form')
    </form>
</div>
</body>
</html>
