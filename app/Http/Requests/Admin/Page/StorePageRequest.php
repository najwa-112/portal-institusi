<?php

namespace App\Http\Requests\Admin\Page;

use App\Models\Page;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('create', Page::class) ?? false; }

    protected function prepareForValidation(): void
    {
        $title = (string) $this->input('title', '');
        $this->merge([
            'slug' => $this->filled('slug') ? Slugger::unique((string) $this->input('slug'), Page::class) : Slugger::unique($title, Page::class),
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('pages', 'slug')],
            'section' => ['nullable', 'string', 'max:50'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable','file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
