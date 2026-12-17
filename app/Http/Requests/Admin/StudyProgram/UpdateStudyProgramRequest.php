<?php

namespace App\Http\Requests\Admin\StudyProgram;

use App\Models\StudyProgram;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudyProgramRequest extends FormRequest
{
    public function authorize(): bool { $m=$this->route('study_program'); return $m instanceof StudyProgram && ($this->user()?->can('update',$m) ?? false); }
    protected function prepareForValidation(): void
    {
        $m=$this->route('study_program');
        $source = $this->filled('slug') ? (string)$this->input('slug') : (string)$this->input('name','');
        $this->merge(['slug'=>Slugger::unique($source, StudyProgram::class,'slug',$m?->id), 'is_active'=>$this->boolean('is_active')]);
    }
    public function rules(): array
    {
        $m=$this->route('study_program');
        return [
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','alpha_dash', Rule::unique('study_programs','slug')->ignore($m?->id)],
            'code' => ['nullable','string','max:50'],
            'level' => ['nullable','string','max:100'],
            'department' => ['required','string','max:255'],
            'department_description' => ['nullable','string'],
            'accreditation' => ['nullable','string','max:100'],
            'description' => ['nullable','string'],
            'image' => ['nullable','file','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_image' => ['nullable','boolean'],
            'sort_order' => ['nullable','integer','min:0','max:65535'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
