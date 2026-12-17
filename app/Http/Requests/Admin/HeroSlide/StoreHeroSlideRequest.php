<?php

namespace App\Http\Requests\Admin\HeroSlide;
use App\Models\HeroSlide; use Illuminate\Foundation\Http\FormRequest;
class StoreHeroSlideRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->can('create', HeroSlide::class) ?? false; }
    protected function prepareForValidation(): void { $this->merge(['is_active'=>$this->boolean('is_active')]); }
    public function rules(): array { return [
        'badge'=>['nullable','string','max:100'],'title'=>['required','string','max:255'],'subtitle'=>['nullable','string'],
        'cta_label'=>['nullable','string','max:100'],'cta_url'=>['nullable','string','max:255'],
        'secondary_label'=>['nullable','string','max:100'],'secondary_url'=>['nullable','string','max:255'],
        'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'sort_order'=>['nullable','integer','min:0','max:65535'],'is_active'=>['nullable','boolean'],
    ]; }
}
