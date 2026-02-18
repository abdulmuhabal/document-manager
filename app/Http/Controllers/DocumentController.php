<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\RedirectResponse;

class DocumentController extends Controller
{
    public function index(): View
    {
        $documents = Document::query()->latest()->paginate(10);

        return view('documents.index', compact('documents'));
    }

    public function create(): View
    {
        return view('documents.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $file = $validated['file'];
        $path = $file->store('documents', 'public');

        Document::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document created successfully.');
    }

    public function show(Document $document): StreamedResponse
    {
        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $downloadName = $extension !== '' ? "{$document->title}.{$extension}" : $document->title;

        return Storage::disk('public')->download($document->file_path, $downloadName);
    }

    public function edit(Document $document): View
    {
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $validated = $request->validate($this->rules(false));

        $payload = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ];

        if (isset($validated['file'])) {
            Storage::disk('public')->delete($document->file_path);
            $file = $validated['file'];
            $payload['file_path'] = $file->store('documents', 'public');
            $payload['mime_type'] = $file->getClientMimeType();
            $payload['file_size'] = $file->getSize();
        }

        $document->update($payload);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document updated successfully.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document deleted successfully.');
    }

    /**
     * @return array<string, array<int, string>|string>
     */
    private function rules(bool $isCreate = true): array
    {
        $fileRules = ['file', 'max:10240'];

        if ($isCreate) {
            array_unshift($fileRules, 'required');
        } else {
            array_unshift($fileRules, 'nullable');
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => $fileRules,
        ];
    }
}
