<?php

namespace App\Http\Requests\Admin\StudentAchievement;
use App\Models\StudentAchievement; use App\Support\Slugger; use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
class UpdateStudentAchievementRequest extends FormRequest {
    public function authorize(): bool { $m=$this->route('student_achievement'); return $m instanceof StudentAchievement && ($this->user()?->can('update',$m) ?? false); }
    protected function prepareForValidation(): void { $m=$this->route('student_achievement'); $source=$this->filled('slug')?(string)$this->input('slug'):(string)$this->input('title',''); $this->merge(['slug'=>Slugger::unique($source,StudentAchievement::class,'slug',$m?->id),'is_published'=>$this->boolean('is_published')]); }
    public function rules(): array { $m=$this->route('student_achievement'); return ['title'=>['required','string','max:255'],'slug'=>['required','string','max:255','alpha_dash',Rule::unique('student_achievements','slug')->ignore($m?->id)],'type'=>['required',Rule::in(['prestasi','kegiatan'])],'description'=>['nullable','string'],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'remove_image'=>['nullable','boolean'],'event_date'=>['nullable','date'],'is_published'=>['nullable','boolean']]; }
}
