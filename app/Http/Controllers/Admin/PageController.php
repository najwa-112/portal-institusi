<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Page\StorePageRequest;
use App\Http\Requests\Admin\Page\UpdatePageRequest;
use App\Models\Page;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Page::class);
        $search = trim((string) $request->query('q', ''));
        $pages = Page::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($i) => $i->whereLike('title', "%{$search}%")->orWhereLike('slug', "%{$search}%")->orWhereLike('section', "%{$search}%")))
            ->orderBy('section')->orderBy('title')
            ->paginate(10)->withQueryString();
        return view('admin.pages.index', compact('pages', 'search'));
    }

    public function create(): View
    {
        Gate::authorize('create', Page::class);
        return view('admin.pages.create');
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        $newPath = $image ? ImageStorage::store($image, 'pages') : null;
        $data['image_path'] = $newPath;
        $data['is_published'] = (bool) ($data['is_published'] ?? false);
        unset($data['image']);

        ImageStorage::withUploadedImage($newPath, null, fn () => Page::query()->create($data));

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        Gate::authorize('update', $page);
        return view('admin.pages.edit', compact('page'));
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        $removeImage = (bool) ($data['remove_image'] ?? false);
        unset($data['image'], $data['remove_image']);
        $newPath = $image ? ImageStorage::store($image, 'pages') : null;
        $oldPath = $page->image_path;
        $data['image_path'] = $newPath ?? ($removeImage ? null : $oldPath);
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        ImageStorage::withUploadedImage($newPath, ($newPath || $removeImage) ? $oldPath : null, fn () => $page->update($data));
        if (! $newPath && $removeImage && $oldPath) {
            ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences());
        }

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        Gate::authorize('delete', $page);
        $oldPath = $page->image_path;
        DB::transaction(fn () => $page->delete());
        if ($oldPath) {
            ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences());
        }
        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dihapus.');
    }
}
