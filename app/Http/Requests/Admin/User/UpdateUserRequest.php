<?php

namespace App\Http\Requests\Admin\User;
use App\Models\User; use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule; use Illuminate\Validation\Rules\Password;
class UpdateUserRequest extends FormRequest {
    public function authorize(): bool { $m=$this->route('user'); return $m instanceof User && ($this->user()?->can('update',$m) ?? false); }
    protected function prepareForValidation(): void { $this->merge(['is_active'=>$this->boolean('is_active')]); }
    public function rules(): array { $m=$this->route('user'); return ['name'=>['required','string','max:255'],'email'=>['required','string','lowercase','email','max:255',Rule::unique('users','email')->ignore($m?->id)],'role'=>['required',Rule::in(['admin','editor'])],'is_active'=>['nullable','boolean'],'password'=>['nullable','confirmed',Password::defaults()]]; }
}
