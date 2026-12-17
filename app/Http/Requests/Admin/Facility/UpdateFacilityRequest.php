<?php

namespace App\Http\Requests\Admin\Facility;

use App\Models\Facility;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFacilityRequest extends FormRequest
{
    public function authorize(): bool { $m=$this->route('facility'); return $m instanceof Facility && ($this->user()?->can('update',$m) ?? false); }
    protected function prepareForValidation(): void
    { $m=$this->route('facility'); $source=$this->filled('slug')?(string)$this->input('slug'):(string)$this->input('name',''); $this->merge(['slug'=>Slugger::unique($source,Facility::class,'slug',$m?->id),'is_active'=>$this->boolean('is_active')]); }
    public function rules(): array
    { $m=$this->route('facility'); return [
        'name'=>['required','string','max:255'],'slug'=>['required','string','max:255','alpha_dash',Rule::unique('facilities','slug')->ignore($m?->id)],'category'=>['nullable','string','max:100'],'location'=>['nullable','string','max:255'],'description'=>['nullable','string'],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'remove_image'=>['nullable','boolean'],'sort_order'=>['nullable','integer','min:0','max:65535'],'is_active'=>['nullable','boolean'],
    ]; }
}
