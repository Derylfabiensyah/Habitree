<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSubmissionRequest extends FormRequest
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
            'proof_text' => ['nullable', 'string', 'min:10', 'max:2000'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'shared_to_circle' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Ensure user submits at least text explanation or proof image.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $hasText = trim((string) $this->input('proof_text', '')) !== '';
            $hasImage = $this->hasFile('proof_image');

            if (! $hasText && ! $hasImage) {
                $validator->errors()->add(
                    'proof_text',
                    'Minimal isi catatan refleksi atau unggah foto bukti langkah ini.'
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
            'proof_text.min' => 'Catatan refleksi minimal 10 karakter agar tersimpan dengan jelas di jurnalmu.',
            'proof_image.image' => 'File bukti harus berupa gambar yang valid.',
            'proof_image.mimes' => 'Format foto bukti hanya boleh JPG, JPEG, PNG, atau WebP.',
            'proof_image.max' => 'Ukuran foto bukti maksimal 2MB.',
        ];
    }
}
