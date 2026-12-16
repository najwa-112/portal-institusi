<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudentAchievement;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'posts' => Post::query()->count(),
                'studyPrograms' => StudyProgram::query()->count(),
                'facilities' => Facility::query()->count(),
                'achievements' => StudentAchievement::query()->count(),
            ],
        ]);
    }
}
