<?php

namespace App\Http\Requests\Admin\Facility;

use App\Models\Facility;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFacilityRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('create', Facility::class) ?? false; }
    protected function prepareForValidation(): void
    {
        $name = (string) $this->input('name', '');
        $this->merge(['slug' => $this->filled('slug') ? Slugger::unique((string)$this->input('slug'), Facility::class) : Slugger::unique($name, Facility::class), 'is_active' => $this->boolean('is_active')]);
    }
    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','alpha_dash', Rule::unique('facilities','slug')],
            'category' => ['nullable','string','max:100'],
            'location' => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'image' => ['nullable','file','mimes:jpg,jpeg,png,webp','max:2048'],
            'sort_order' => ['nullable','integer','min:0','max:65535'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
