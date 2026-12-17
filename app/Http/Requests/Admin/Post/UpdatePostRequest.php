<?php

namespace App\Http\Requests\Admin\Post;

use App\Models\Post;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');
        return $post instanceof Post && ($this->user()?->can('update', $post) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $post = $this->route('post');
        $title = (string) $this->input('title', '');
        $source = $this->filled('slug') ? (string) $this->input('slug') : $title;
        $this->merge([
            'slug' => Slugger::unique($source, Post::class, 'slug', $post?->id),
        ]);
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'type' => ['required', Rule::in(['berita', 'pengumuman'])],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
