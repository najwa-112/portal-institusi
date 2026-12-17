<?php

namespace App\Http\Requests\Admin\Testimonial;
use App\Models\Testimonial; use Illuminate\Foundation\Http\FormRequest;
class UpdateTestimonialRequest extends FormRequest {
    public function authorize(): bool { $m=$this->route('testimonial'); return $m instanceof Testimonial && ($this->user()?->can('update',$m) ?? false); }
    protected function prepareForValidation(): void { $this->merge(['is_active'=>$this->boolean('is_active')]); }
    public function rules(): array { return [
        'name'=>['required','string','max:255'],'role'=>['nullable','string','max:255'],'quote'=>['required','string'],
        'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'remove_image'=>['nullable','boolean'],'sort_order'=>['nullable','integer','min:0','max:65535'],'is_active'=>['nullable','boolean'],
    ]; }
}
