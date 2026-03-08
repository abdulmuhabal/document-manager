<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\HttpException;

class FolderController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if (isset($validated['parent_id'])) {
            $this->ensureFolderOwnershipById((int) $validated['parent_id']);
        }

        Folder::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'parent_id' => $validated['parent_id'] ?? null,
            'icon' => $validated['icon'] ?? 'folder',
            'color' => $validated['color'] ?? 'sky',
        ]);

        return back()->with('success', 'Directory created successfully.');
    }

    public function update(Request $request, Folder $folder): RedirectResponse
    {
        $this->ensureFolderOwnership($folder);

        $validated = $request->validate($this->rules($folder->id));

        if (isset($validated['parent_id'])) {
            $parentId = (int) $validated['parent_id'];

            if ($parentId === $folder->id) {
                return back()->withErrors(['parent_id' => 'A directory cannot be its own parent.'])->withInput();
            }

            $this->ensureFolderOwnershipById($parentId);

            if ($this->isDescendant($parentId, $folder->id)) {
                return back()->withErrors(['parent_id' => 'Cannot move a directory into one of its descendants.'])->withInput();
            }
        }

        $folder->update([
            'name' => $validated['name'],
            'parent_id' => $validated['parent_id'] ?? null,
            'icon' => $validated['icon'] ?? $folder->icon,
            'color' => $validated['color'] ?? $folder->color,
        ]);

        return back()->with('success', 'Directory updated successfully.');
    }

    public function destroy(Folder $folder): RedirectResponse
    {
        $this->ensureFolderOwnership($folder);

        $ids = $this->collectDescendantIds($folder);
        $ids[] = $folder->id;

        Folder::query()
            ->where('user_id', auth()->id())
            ->whereIn('id', $ids)
            ->delete();

        return back()->with('success', 'Directory deleted successfully.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?int $folderId = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('folders', 'name')
                    ->where(fn ($query) => $query
                        ->where('user_id', auth()->id())
                        ->where('parent_id', request('parent_id')))
                    ->ignore($folderId),
            ],
            'parent_id' => ['nullable', 'integer'],
            'icon' => ['nullable', Rule::in(array_keys($this->iconMap()))],
            'color' => ['nullable', Rule::in(array_keys($this->colorMap()))],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function iconMap(): array
    {
        return [
            'folder' => 'Folder',
            'briefcase' => 'Work',
            'image' => 'Media',
            'book' => 'Notes',
            'lock' => 'Private',
            'archive' => 'Archive',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function colorMap(): array
    {
        return [
            'sky' => 'Blue',
            'emerald' => 'Green',
            'amber' => 'Amber',
            'rose' => 'Rose',
            'violet' => 'Violet',
            'slate' => 'Slate',
        ];
    }

    private function ensureFolderOwnershipById(int $folderId): void
    {
        $exists = Folder::query()
            ->where('id', $folderId)
            ->where('user_id', auth()->id())
            ->exists();

        if (! $exists) {
            throw new HttpException(403, 'You are not allowed to use this directory.');
        }
    }

    private function ensureFolderOwnership(Folder $folder): void
    {
        if ($folder->user_id !== auth()->id()) {
            throw new HttpException(403, 'You are not allowed to modify this directory.');
        }
    }

    private function isDescendant(int $candidateId, int $ancestorId): bool
    {
        $current = Folder::query()->find($candidateId);

        while ($current !== null && $current->parent_id !== null) {
            if ((int) $current->parent_id === $ancestorId) {
                return true;
            }

            $current = Folder::query()->find($current->parent_id);
        }

        return false;
    }

    /**
     * @return array<int, int>
     */
    private function collectDescendantIds(Folder $folder): array
    {
        $allFolders = Folder::query()
            ->where('user_id', auth()->id())
            ->get(['id', 'parent_id']);

        $childrenByParent = [];
        foreach ($allFolders as $item) {
            if ($item->parent_id === null) {
                continue;
            }

            $childrenByParent[(int) $item->parent_id][] = (int) $item->id;
        }

        $stack = $childrenByParent[$folder->id] ?? [];
        $ids = [];

        while ($stack !== []) {
            $id = array_pop($stack);
            if ($id === null) {
                continue;
            }

            $ids[] = $id;

            foreach ($childrenByParent[$id] ?? [] as $childId) {
                $stack[] = $childId;
            }
        }

        return $ids;
    }
}
