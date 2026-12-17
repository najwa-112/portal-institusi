<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Testimonial\StoreTestimonialRequest;
use App\Http\Requests\Admin\Testimonial\UpdateTestimonialRequest;
use App\Models\Testimonial;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Testimonial::class);
        $search = trim((string) $request->query('q', ''));
        $testimonials = Testimonial::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($i) => $i->whereLike('name', "%{$search}%")->orWhereLike('role', "%{$search}%")->orWhereLike('quote', "%{$search}%")))
            ->orderBy('sort_order')->orderBy('id')->paginate(10)->withQueryString();
        return view('admin.testimonials.index', compact('testimonials', 'search'));
    }
    public function create(): View { Gate::authorize('create', Testimonial::class); return view('admin.testimonials.create'); }
    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $newPath = $image ? ImageStorage::store($image, 'testimonials') : null;
        $data['image_path'] = $newPath; $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0); unset($data['image']);
        ImageStorage::withUploadedImage($newPath, null, fn () => Testimonial::query()->create($data));
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil ditambahkan.');
    }
    public function edit(Testimonial $testimonial): View { Gate::authorize('update', $testimonial); return view('admin.testimonials.edit', compact('testimonial')); }
    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $removeImage = (bool) ($data['remove_image'] ?? false); unset($data['image'], $data['remove_image']);
        $newPath = $image ? ImageStorage::store($image, 'testimonials') : null; $oldPath = $testimonial->image_path;
        $data['image_path'] = $newPath ?? ($removeImage ? null : $oldPath); $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        ImageStorage::withUploadedImage($newPath, ($newPath || $removeImage) ? $oldPath : null, fn () => $testimonial->update($data));
        if (! $newPath && $removeImage && $oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }
    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('delete', $testimonial); $oldPath = $testimonial->image_path; DB::transaction(fn () => $testimonial->delete());
        if ($oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }
}
