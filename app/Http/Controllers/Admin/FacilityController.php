<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Facility\StoreFacilityRequest;
use App\Http\Requests\Admin\Facility\UpdateFacilityRequest;
use App\Models\Facility;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);
        $search = trim((string) $request->query('q', ''));
        $facilities = Facility::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($i) => $i->whereLike('name', "%{$search}%")->orWhereLike('category', "%{$search}%")->orWhereLike('location', "%{$search}%")))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(10)->withQueryString();
        return view('admin.facilities.index', compact('facilities', 'search'));
    }
    public function create(): View { Gate::authorize('create', Facility::class); return view('admin.facilities.create'); }
    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $newPath = $image ? ImageStorage::store($image, 'facilities') : null;
        $data['image_path'] = $newPath; $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0); unset($data['image']);
        ImageStorage::withUploadedImage($newPath, null, fn () => Facility::query()->create($data));
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }
    public function edit(Facility $facility): View { Gate::authorize('update', $facility); return view('admin.facilities.edit', compact('facility')); }
    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $removeImage = (bool) ($data['remove_image'] ?? false); unset($data['image'], $data['remove_image']);
        $newPath = $image ? ImageStorage::store($image, 'facilities') : null; $oldPath = $facility->image_path;
        $data['image_path'] = $newPath ?? ($removeImage ? null : $oldPath); $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        ImageStorage::withUploadedImage($newPath, ($newPath || $removeImage) ? $oldPath : null, fn () => $facility->update($data));
        if (! $newPath && $removeImage && $oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }
    public function destroy(Facility $facility): RedirectResponse
    {
        Gate::authorize('delete', $facility); $oldPath = $facility->image_path; DB::transaction(fn () => $facility->delete());
        if ($oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
