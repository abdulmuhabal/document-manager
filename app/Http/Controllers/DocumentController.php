<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $folderId = $request->integer('folder');

        $folders = Folder::query()
            ->where('user_id', auth()->id())
            ->withCount('documents')
            ->get();

        $folderIds = $folderId > 0
            ? $this->folderAndDescendantIds($folderId, $folders)
            : [];

        $documents = Document::query()
            ->where('user_id', auth()->id())
            ->with('folder')
            ->when($folderIds !== [], fn ($query) => $query->whereIn('folder_id', $folderIds))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalDocuments = Document::query()->where('user_id', auth()->id())->count();
        $totalBytes = Document::query()->where('user_id', auth()->id())->sum('file_size');
        $currentFolder = $folders->firstWhere('id', $folderId);
        $folderTree = $this->buildFolderTree($folders);
        $folderOptions = $this->flattenFolderTree($folderTree);

        return view('documents.index', compact(
            'documents',
            'folderTree',
            'folderOptions',
            'folderId',
            'currentFolder',
            'folderIds',
            'totalDocuments',
            'totalBytes',
        ));
    }

    public function create(): View
    {
        $folders = Folder::query()
            ->where('user_id', auth()->id())
            ->get();
        $folderOptions = $this->flattenFolderTree($this->buildFolderTree($folders));

        return view('documents.create', compact('folderOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $file = $validated['file'];
        $path = $file->store('documents', 'public');

        Document::create([
            'user_id' => auth()->id(),
            'folder_id' => $validated['folder_id'] ?? null,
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
        $this->ensureOwner($document);

        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $downloadName = $extension !== '' ? "{$document->title}.{$extension}" : $document->title;

        return Storage::disk('public')->download($document->file_path, $downloadName);
    }

    public function edit(Document $document): View
    {
        $this->ensureOwner($document);

        $folders = Folder::query()
            ->where('user_id', auth()->id())
            ->get();
        $folderOptions = $this->flattenFolderTree($this->buildFolderTree($folders));

        return view('documents.edit', compact('document', 'folderOptions'));
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $this->ensureOwner($document);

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

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document updated successfully.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $this->ensureOwner($document);

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document deleted successfully.');
    }

    public function move(Request $request, Document $document): JsonResponse
    {
        $this->ensureOwner($document);

        $validated = $request->validate([
            'folder_id' => [
                'nullable',
                'integer',
                Rule::exists('folders', 'id')->where(fn ($query) => $query->where('user_id', auth()->id())),
            ],
        ]);

        $document->update([
            'folder_id' => $validated['folder_id'] ?? null,
        ]);

        return response()->json([
            'message' => 'Document moved successfully.',
            'document_id' => $document->id,
            'folder_id' => $document->folder_id,
        ]);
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
            'folder_id' => [
                'nullable',
                'integer',
                Rule::exists('folders', 'id')->where(fn ($query) => $query->where('user_id', auth()->id())),
            ],
            'file' => $fileRules,
        ];
    }

    private function ensureOwner(Document $document): void
    {
        if ($document->user_id !== auth()->id()) {
            throw new HttpException(403, 'You are not allowed to access this document.');
        }
    }

    /**
     * @param \Illuminate\Support\Collection<int, Folder> $folders
     * @return array<int, array<string, mixed>>
     */
    private function buildFolderTree($folders, ?int $parentId = null): array
    {
        $nodes = $folders
            ->where('parent_id', $parentId)
            ->sortBy('name')
            ->values();

        $tree = [];
        foreach ($nodes as $folder) {
            $tree[] = [
                'folder' => $folder,
                'children' => $this->buildFolderTree($folders, $folder->id),
            ];
        }

        return $tree;
    }

    /**
     * @param array<int, array<string, mixed>> $tree
     * @return array<int, array{id: int, name: string, depth: int, icon: string, color: string}>
     */
    private function flattenFolderTree(array $tree, int $depth = 0): array
    {
        $items = [];

        foreach ($tree as $node) {
            /** @var Folder $folder */
            $folder = $node['folder'];
            $items[] = [
                'id' => $folder->id,
                'name' => $folder->name,
                'depth' => $depth,
                'icon' => $folder->icon,
                'color' => $folder->color,
            ];

            $items = [...$items, ...$this->flattenFolderTree($node['children'], $depth + 1)];
        }

        return $items;
    }

    /**
     * @param \Illuminate\Support\Collection<int, Folder> $folders
     * @return array<int, int>
     */
    private function folderAndDescendantIds(int $folderId, $folders): array
    {
        $owned = $folders->firstWhere('id', $folderId);
        if (! $owned) {
            return [];
        }

        $childrenByParent = [];
        foreach ($folders as $folder) {
            if ($folder->parent_id === null) {
                continue;
            }

            $childrenByParent[(int) $folder->parent_id][] = (int) $folder->id;
        }

        $ids = [$folderId];
        $stack = [$folderId];

        while ($stack !== []) {
            $current = array_pop($stack);
            if ($current === null) {
                continue;
            }

            foreach ($childrenByParent[$current] ?? [] as $childId) {
                $ids[] = $childId;
                $stack[] = $childId;
            }
        }

        return array_values(array_unique($ids));
    }
}
