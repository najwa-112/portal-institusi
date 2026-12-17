<?php

namespace App\Http\Requests\Admin\StudyProgram;

use App\Models\StudyProgram;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudyProgramRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('create', StudyProgram::class) ?? false; }
    protected function prepareForValidation(): void
    {
        $name = (string) $this->input('name', '');
        $this->merge(['slug' => $this->filled('slug') ? Slugger::unique((string) $this->input('slug'), StudyProgram::class) : Slugger::unique($name, StudyProgram::class), 'is_active' => $this->boolean('is_active')]);
    }
    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','alpha_dash', Rule::unique('study_programs','slug')],
            'code' => ['nullable','string','max:50'],
            'level' => ['nullable','string','max:100'],
            'department' => ['required','string','max:255'],
            'department_description' => ['nullable','string'],
            'accreditation' => ['nullable','string','max:100'],
            'description' => ['nullable','string'],
            'image' => ['nullable','file','mimes:jpg,jpeg,png,webp','max:2048'],
            'sort_order' => ['nullable','integer','min:0','max:65535'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
