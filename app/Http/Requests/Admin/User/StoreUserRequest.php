<?php

namespace App\Http\Requests\Admin\User;
use App\Models\User; use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule; use Illuminate\Validation\Rules\Password;
class StoreUserRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->can('create', User::class) ?? false; }
    protected function prepareForValidation(): void { $this->merge(['is_active'=>$this->boolean('is_active')]); }
    public function rules(): array { return ['name'=>['required','string','max:255'],'email'=>['required','string','lowercase','email','max:255',Rule::unique('users','email')],'role'=>['required',Rule::in(['admin','editor'])],'is_active'=>['nullable','boolean'],'password'=>['required','confirmed',Password::defaults()]]; }
}
