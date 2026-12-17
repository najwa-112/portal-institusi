<?php

namespace App\Http\Requests\Admin\Page;

use App\Models\Page;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');
        return $page instanceof Page && ($this->user()?->can('update', $page) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $page = $this->route('page');
        $source = $this->filled('slug') ? (string) $this->input('slug') : (string) $this->input('title', '');
        $this->merge(['slug' => Slugger::unique($source, Page::class, 'slug', $page?->id), 'is_published' => $this->boolean('is_published')]);
    }

    public function rules(): array
    {
        $page = $this->route('page');
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'section' => ['nullable', 'string', 'max:50'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable','file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
