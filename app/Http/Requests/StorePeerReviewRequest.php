<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePeerReviewRequest extends FormRequest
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
            'decision' => ['nullable', Rule::in(['approve'])],
            'feedback' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'decision.in' => 'Di Lingkar Apresiasi hanya tersedia dukungan positif.',
            'feedback.required' => 'Tuliskan pesan semangat singkat terlebih dahulu.',
            'feedback.min' => 'Pesan semangat minimal 3 karakter.',
            'feedback.max' => 'Pesan semangat maksimal 500 karakter.',
        ];
    }
}
