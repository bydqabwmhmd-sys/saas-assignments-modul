<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Assignment;
use App\Models\AssignmentReview;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAssignmentReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assignment = $this->route('assignment');

        if (! $assignment instanceof Assignment || $this->user() === null) {
            return false;
        }

        return $this->user()->can('review', $assignment);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'decision' => [
                'required',
                'string',
                Rule::in([
                    AssignmentReview::DECISION_APPROVED,
                    AssignmentReview::DECISION_NEEDS_REVISION,
                ]),
            ],
            'feedback' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'score.required' => 'الدرجة مطلوبة.',
            'score.integer' => 'يجب أن تكون الدرجة رقماً صحيحاً.',
            'score.min' => 'الحد الأدنى للدرجة هو 0.',
            'score.max' => 'الحد الأقصى للدرجة هو 100.',
            'decision.required' => 'القرار النهائي للمراجعة مطلوب.',
            'decision.in' => 'القرار يجب أن يكون approved أو needs_revision.',
            'feedback.required' => 'ملاحظات المراجعة مطلوبة.',
            'feedback.min' => 'يجب ألا تقل ملاحظات المراجعة عن 5 أحرف.',
            'feedback.max' => 'يجب ألا تتجاوز ملاحظات المراجعة 2000 حرف.',
        ];
    }
}
