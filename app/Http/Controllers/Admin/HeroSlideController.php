<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlide\StoreHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', HeroSlide::class);
        $search = trim((string) $request->query('q', ''));
        $heroSlides = HeroSlide::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($i) => $i->whereLike('title', "%{$search}%")->orWhereLike('badge', "%{$search}%")))
            ->orderBy('sort_order')->orderBy('id')->paginate(10)->withQueryString();
        return view('admin.hero-slides.index', compact('heroSlides', 'search'));
    }
    public function create(): View { Gate::authorize('create', HeroSlide::class); return view('admin.hero-slides.create'); }
    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $newPath = $image ? ImageStorage::store($image, 'hero-slides') : null;
        $data['image_path'] = $newPath; $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0); unset($data['image']);
        ImageStorage::withUploadedImage($newPath, null, fn () => HeroSlide::query()->create($data));
        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil ditambahkan.');
    }
    public function edit(HeroSlide $heroSlide): View { Gate::authorize('update', $heroSlide); return view('admin.hero-slides.edit', compact('heroSlide')); }
    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $removeImage = (bool) ($data['remove_image'] ?? false); unset($data['image'], $data['remove_image']);
        $newPath = $image ? ImageStorage::store($image, 'hero-slides') : null; $oldPath = $heroSlide->image_path;
        $data['image_path'] = $newPath ?? ($removeImage ? null : $oldPath); $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        ImageStorage::withUploadedImage($newPath, ($newPath || $removeImage) ? $oldPath : null, fn () => $heroSlide->update($data));
        if (! $newPath && $removeImage && $oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil diperbarui.');
    }
    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('delete', $heroSlide); $oldPath = $heroSlide->image_path; DB::transaction(fn () => $heroSlide->delete());
        if ($oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil dihapus.');
    }
}
