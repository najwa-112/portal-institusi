<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Post\StorePostRequest;
use App\Http\Requests\Admin\Post\UpdatePostRequest;
use App\Models\Post;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $posts = Post::query()
            ->with('user:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('slug', "%{$search}%")
                        ->orWhereLike('category', "%{$search}%")
                        ->orWhereLike('excerpt', "%{$search}%");
                });
            })
            ->when(in_array($type, ['berita', 'pengumuman'], true), fn ($query) => $query->where('type', $type))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'search', 'type'));
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);
        return view('admin.posts.create');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        $newPath = $image ? ImageStorage::store($image, 'posts') : null;
        $data['user_id'] = $request->user()->id;
        $data['image_path'] = $newPath;
        unset($data['image']);

        ImageStorage::withUploadedImage($newPath, null, function () use ($data) {
            Post::query()->create($data);
        });

        return redirect()->route('admin.posts.index')->with('status', 'Berita/pengumuman berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);
        return view('admin.posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        $removeImage = (bool) ($data['remove_image'] ?? false);
        unset($data['image'], $data['remove_image']);

        $newPath = $image ? ImageStorage::store($image, 'posts') : null;
        $oldPath = $post->image_path;
        $data['image_path'] = $newPath ?? ($removeImage ? null : $oldPath);

        ImageStorage::withUploadedImage($newPath, ($newPath || $removeImage) ? $oldPath : null, function () use ($post, $data) {
            $post->update($data);
        });

        if (! $newPath && $removeImage && $oldPath) {
            ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences());
        }

        return redirect()->route('admin.posts.index')->with('status', 'Berita/pengumuman berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);
        $oldPath = $post->image_path;

        DB::transaction(fn () => $post->delete());

        if ($oldPath) {
            ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences());
        }

        return redirect()->route('admin.posts.index')->with('status', 'Berita/pengumuman berhasil dihapus.');
    }
}
