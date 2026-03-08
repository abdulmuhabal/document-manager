<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index(): JsonResponse
    {
        $documents = Document::query()->latest()->get()->map(fn (Document $document) => $this->transform($document));

        return response()->json($documents);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());
        $file = $validated['file'];
        $path = $file->store('documents', 'public');

        $document = Document::create([
            'folder_id' => $validated['folder_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return response()->json($this->transform($document), 201);
    }

    public function show(Document $document): JsonResponse
    {
        return response()->json($this->transform($document));
    }

    public function update(Request $request, Document $document): JsonResponse
    {
        $validated = $request->validate($this->rules(false));

        $payload = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'folder_id' => $validated['folder_id'] ?? null,
        ];

        if (isset($validated['file'])) {
            Storage::disk('public')->delete($document->file_path);
            $file = $validated['file'];
            $payload['file_path'] = $file->store('documents', 'public');
            $payload['mime_type'] = $file->getClientMimeType();
            $payload['file_size'] = $file->getSize();
        }

        $document->update($payload);

        return response()->json($this->transform($document->fresh()));
    }

    public function destroy(Document $document): Response
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return response()->noContent();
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
            'folder_id' => ['nullable', 'integer', Rule::exists('folders', 'id')],
            'file' => $fileRules,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function transform(Document $document): array
    {
        return [
            'id' => $document->id,
            'title' => $document->title,
            'description' => $document->description,
            'folder_id' => $document->folder_id,
            'mime_type' => $document->mime_type,
            'file_size' => $document->file_size,
            'api_url' => route('api.documents.show', $document),
            'download_url' => route('documents.show', $document),
            'created_at' => $document->created_at,
            'updated_at' => $document->updated_at,
        ];
    }
}
