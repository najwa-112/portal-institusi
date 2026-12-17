<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgram\StoreStudyProgramRequest;
use App\Http\Requests\Admin\StudyProgram\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);
        $search = trim((string) $request->query('q', ''));
        $studyPrograms = StudyProgram::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($i) => $i->whereLike('name', "%{$search}%")->orWhereLike('department', "%{$search}%")->orWhereLike('code', "%{$search}%")->orWhereLike('level', "%{$search}%")))
            ->orderBy('department')->orderBy('sort_order')->orderBy('name')
            ->paginate(10)->withQueryString();
        return view('admin.study-programs.index', compact('studyPrograms', 'search'));
    }
    public function create(): View { Gate::authorize('create', StudyProgram::class); return view('admin.study-programs.create'); }
    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $newPath = $image ? ImageStorage::store($image, 'study-programs') : null;
        $data['image_path'] = $newPath; $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0); unset($data['image']);
        ImageStorage::withUploadedImage($newPath, null, fn () => StudyProgram::query()->create($data));
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }
    public function edit(StudyProgram $studyProgram): View { Gate::authorize('update', $studyProgram); return view('admin.study-programs.edit', compact('studyProgram')); }
    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated(); $image = $request->file('image'); $removeImage = (bool) ($data['remove_image'] ?? false); unset($data['image'], $data['remove_image']);
        $newPath = $image ? ImageStorage::store($image, 'study-programs') : null; $oldPath = $studyProgram->image_path;
        $data['image_path'] = $newPath ?? ($removeImage ? null : $oldPath); $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        ImageStorage::withUploadedImage($newPath, ($newPath || $removeImage) ? $oldPath : null, fn () => $studyProgram->update($data));
        if (! $newPath && $removeImage && $oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }
    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('delete', $studyProgram); $oldPath = $studyProgram->image_path; DB::transaction(fn () => $studyProgram->delete());
        if ($oldPath) { ImageStorage::deleteIfUnused($oldPath, ImageStorage::contentImageReferences()); }
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
