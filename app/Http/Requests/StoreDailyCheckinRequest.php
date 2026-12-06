<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreDailyCheckinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sleep_ok' => ['nullable', 'boolean'],
            'finance_ok' => ['nullable', 'boolean'],
            'green_ok' => ['nullable', 'boolean'],
            'note' => ['nullable', 'string', 'max:300'],
        ];
    }

    /**
     * Pastikan pengguna mencentang minimal satu kebiasaan hari ini.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $anyChecked = $this->boolean('sleep_ok')
                || $this->boolean('finance_ok')
                || $this->boolean('green_ok');

            if (! $anyChecked) {
                $validator->errors()->add(
                    'sleep_ok',
                    'Centang minimal satu kebiasaan yang sudah kamu jaga hari ini.'
                );
            }
        });
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'note.max' => 'Catatan singkat maksimal 300 karakter.',
        ];
    }
}
