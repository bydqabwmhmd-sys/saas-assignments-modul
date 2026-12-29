<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssignmentReviewRequest;
use App\Models\Assignment;
use App\Models\AssignmentReview;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AssignmentReviewController extends Controller
{
    public function store(StoreAssignmentReviewRequest $request, Assignment $assignment): JsonResponse
    {
        /** @var User $reviewer */
        $reviewer = $request->user();

        /** @var array{score: int, decision: string, feedback: string} $validated */
        $validated = $request->validated();

        $review = DB::transaction(function () use ($assignment, $reviewer, $validated): AssignmentReview {
            $review = AssignmentReview::query()->create([
                'assignment_id' => $assignment->id,
                'reviewer_id' => $reviewer->id,
                'score' => $validated['score'],
                'decision' => $validated['decision'],
                'feedback' => $validated['feedback'],
            ]);

            $newStatus = $validated['decision'] === AssignmentReview::DECISION_APPROVED
                ? Assignment::STATUS_APPROVED
                : Assignment::STATUS_NEEDS_REVISION;

            $assignment->update([
                'status' => $newStatus,
            ]);

            return $review;
        });

        $assignment->refresh();

        return response()->json([
            'message' => 'تمت إضافة المراجعة وتحديث حالة المهمة بنجاح.',
            'data' => [
                'review' => $review->load('reviewer:id,name,role'),
                'assignment' => [
                    'id' => $assignment->id,
                    'status' => $assignment->status,
                ],
            ],
        ], 201);
    }
}
