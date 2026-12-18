<?php

namespace App\Http\Requests;

use App\Concerns\PasswordValidationRules;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class PasswordChangeRequest extends FormRequest
{
    use PasswordValidationRules;

    /**
     * Determine if the user is still using a temporary password.
     *
     * The page does not ask for the current password, so nobody else may use it.
     */
    public function authorize(): bool
    {
        return $this->user()->must_change_password;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'password' => [
                ...$this->passwordRules(),
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_string($value) && Hash::check($value, $this->user()->password)) {
                        $fail('仮パスワードとは違うパスワードにしてください');
                    }
                },
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'password.required' => 'パスワードを入力してください',
            'password.min' => ':min文字以上で入力してください',
            'password.confirmed' => '確認用のパスワードと一致しません',
        ];
    }
}
