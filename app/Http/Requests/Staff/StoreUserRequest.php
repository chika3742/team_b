<?php

namespace App\Http\Requests\Staff;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is a staff member.
     */
    public function authorize(): bool
    {
        return $this->user()->can('staff');
    }

    /**
     * Turn full-width and repeated spaces in the name into a single half-width space.
     */
    protected function prepareForValidation(): void
    {
        $name = $this->input('name');

        if (is_string($name)) {
            $this->merge(['name' => Str::squish($name)]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_card_id' => ['bail', 'required', 'string', 'regex:/\A[0-9]+\z/', 'max:20', Rule::unique(User::class)],
            'name' => ['bail', 'required', 'string', 'max:255'],
            'phone' => ['bail', 'required', 'string', 'regex:/\A[0-9]{2,5}-[0-9]{1,4}-[0-9]{3,4}\z/', 'max:20'],
            'email' => ['bail', 'nullable', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'home_facility_id' => ['bail', 'nullable', 'integer', Rule::exists(Facility::class, 'id')],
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
            'user_card_id.required' => '図書館カードの番号を入力してください',
            'user_card_id.regex' => '図書館カードの番号は数字で入力してください',
            'user_card_id.unique' => 'この図書館カードの番号は登録済みです',
            'name.required' => '名前を入力してください',
            'phone.required' => '電話番号を入力してください',
            'phone.regex' => '電話番号はハイフンを入れて入力してください（例：090-1234-5678）',
            'email.email' => 'メールアドレスの形で入力してください',
            'email.unique' => 'このメールアドレスは登録済みです',
            'home_facility_id.*' => 'よく使う館を選んでください',
            '*.max' => ':max文字以内で入力してください',
        ];
    }
}
