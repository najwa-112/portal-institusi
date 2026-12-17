<?php

namespace App\Http\Requests\Admin\StudentAchievement;
use App\Models\StudentAchievement; use App\Support\Slugger; use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
class StoreStudentAchievementRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->can('create', StudentAchievement::class) ?? false; }
    protected function prepareForValidation(): void { $title=(string)$this->input('title',''); $this->merge(['slug'=>$this->filled('slug')?Slugger::unique((string)$this->input('slug'),StudentAchievement::class):Slugger::unique($title,StudentAchievement::class),'is_published'=>$this->boolean('is_published')]); }
    public function rules(): array { return ['title'=>['required','string','max:255'],'slug'=>['required','string','max:255','alpha_dash',Rule::unique('student_achievements','slug')],'type'=>['required',Rule::in(['prestasi','kegiatan'])],'description'=>['nullable','string'],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'event_date'=>['nullable','date'],'is_published'=>['nullable','boolean']]; }
}
