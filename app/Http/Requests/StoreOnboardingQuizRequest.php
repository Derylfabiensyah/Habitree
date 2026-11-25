<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOnboardingQuizRequest extends FormRequest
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
        $isManual = $this->input('mode') === 'manual';

        return [
            'mode' => ['required', Rule::in(['quiz', 'manual'])],
            'primary_class' => [
                Rule::requiredIf($isManual),
                'nullable',
                Rule::in(['The Strategist', 'The Vitality', 'The Guardian']),
            ],
            'answers' => [Rule::requiredIf(! $isManual), 'array'],
            'answers.q1' => [Rule::requiredIf(! $isManual), 'nullable', Rule::in(['a', 'b', 'c'])],
            'answers.q2' => [Rule::requiredIf(! $isManual), 'nullable', Rule::in(['a', 'b', 'c'])],
            'answers.q3' => [Rule::requiredIf(! $isManual), 'nullable', Rule::in(['a', 'b', 'c'])],
            'answers.q4' => [Rule::requiredIf(! $isManual), 'nullable', Rule::in(['a', 'b', 'c'])],
            'answers.q5' => [Rule::requiredIf(! $isManual), 'nullable', Rule::in(['a', 'b', 'c'])],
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
            'primary_class.required' => 'Pilih salah satu Class RPG terlebih dahulu.',
            'answers.*.required' => 'Harap jawab seluruh 5 pertanyaan kuis.',
        ];
    }
}
