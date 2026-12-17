<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentAchievement\StoreStudentAchievementRequest;
use App\Http\Requests\Admin\StudentAchievement\UpdateStudentAchievementRequest;
use App\Models\StudentAchievement;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudentAchievementController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudentAchievement::class);
        $search = trim((string) $request->query('q', ''));
        $studentAchievements = StudentAchievement::query()
            ->with('user:id,name')
            ->when($search !== '', fn ($q) => $q->where(fn ($i) => $i->whereLike('title', "%{$search}%")->orWhereLike('type', "%{$search}%")->orWhereLike('description', "%{$search}%")))
            ->latest('event_date')->latest('id')->paginate(10)->withQueryString();
        return view('admin.student-achievements.index', compact('studentAchievements', 'search'));
    }
    public function create(): View { Gate::authorize('create', StudentAchievement::class); return view('admin.student-achievements.create'); }
    public function store(StoreStudentAchievementRequest $request): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $newPath = $image ? ImageStorage::store($image, 'student-achievements') : null;
        $data['image_path'] = $newPath; $data['user_id'] = $request->user()->id; $data['is_published'] = (bool) ($data['is_published'] ?? false); unset($data['image']);
        ImageStorage::withUploadedImage($newPath, null, fn () => StudentAchievement::query()->create($data));
        return redirect()->route('admin.student-achievements.index')->with('status', 'Prestasi/kegiatan berhasil ditambahkan.');
    }
    public function edit(StudentAchievement $studentAchievement): View { Gate::authorize('update', $studentAchievement); return view('admin.student-achievements.edit', compact('studentAchievement')); }
    public function update(UpdateStudentAchievementRequest $request, StudentAchievement $studentAchievement): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $removeImage = (bool) ($data['remove_image'] ?? false); unset($data['image'], $data['remove_image']);
        $newPath = $image ? ImageStorage::store($image, 'student-achievements') : null; $oldPath = $studentAchievement->image_path;
        $data['image_path'] = $newPath ?? ($removeImage ? null : $oldPath); $data['is_published'] = (bool) ($data['is_published'] ?? false);
        ImageStorage::withUploadedImage($newPath, ($newPath || $removeImage) ? $oldPath : null, fn () => $studentAchievement->update($data));
        if (! $newPath && $removeImage && $oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.student-achievements.index')->with('status', 'Prestasi/kegiatan berhasil diperbarui.');
    }
    public function destroy(StudentAchievement $studentAchievement): RedirectResponse
    {
        Gate::authorize('delete', $studentAchievement); $oldPath = $studentAchievement->image_path; DB::transaction(fn () => $studentAchievement->delete());
        if ($oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.student-achievements.index')->with('status', 'Prestasi/kegiatan berhasil dihapus.');
    }
}
