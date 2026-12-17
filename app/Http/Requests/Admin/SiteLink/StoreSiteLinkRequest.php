<?php

namespace App\Http\Requests\Admin\SiteLink;
use App\Models\SiteLink; use Illuminate\Foundation\Http\FormRequest;
class StoreSiteLinkRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->can('create', SiteLink::class) ?? false; }
    protected function prepareForValidation(): void { $this->merge(['is_active'=>$this->boolean('is_active')]); }
    public function rules(): array { return [
        'label'=>['required','string','max:255'],'url'=>['required','string','max:255'],'group'=>['nullable','string','max:50'],'icon'=>['nullable','string','max:100'],
        'sort_order'=>['nullable','integer','min:0','max:65535'],'is_active'=>['nullable','boolean'],
    ]; }
}
