<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\AssignmentReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AssignmentReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_add_review_and_approve_assignment_in_transaction(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $instructor = User::factory()->create(['role' => 'instructor']);

        $assignment = Assignment::query()->create([
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
            'title' => 'واجب هياكل البيانات',
            'submission_content' => 'رابط المستودع على GitHub',
            'status' => Assignment::STATUS_SUBMITTED,
        ]);

        $response = $this->actingAs($instructor)
            ->postJson(route('assignments.reviews.store', $assignment), [
                'score' => 95,
                'decision' => AssignmentReview::DECISION_APPROVED,
                'feedback' => 'عمل ممتاز وتطبيق نظيف للخوارزميات.',
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.assignment.status', Assignment::STATUS_APPROVED)
            ->assertJsonPath('data.review.score', 95)
            ->assertJsonPath('data.review.decision', AssignmentReview::DECISION_APPROVED);

        $this->assertDatabaseHas('assignment_reviews', [
            'assignment_id' => $assignment->id,
            'reviewer_id' => $instructor->id,
            'score' => 95,
            'decision' => AssignmentReview::DECISION_APPROVED,
        ]);

        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'status' => Assignment::STATUS_APPROVED,
        ]);
    }

    public function test_student_is_forbidden_from_adding_review(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $instructor = User::factory()->create(['role' => 'instructor']);

        $assignment = Assignment::query()->create([
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
            'title' => 'واجب قواعد البيانات',
            'submission_content' => 'ملف SQL مرفق',
            'status' => Assignment::STATUS_SUBMITTED,
        ]);

        $response = $this->actingAs($student)
            ->postJson(route('assignments.reviews.store', $assignment), [
                'score' => 100,
                'decision' => AssignmentReview::DECISION_APPROVED,
                'feedback' => 'مراجعة ذاتية من الطالب',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseCount('assignment_reviews', 0);
        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'status' => Assignment::STATUS_SUBMITTED,
        ]);
    }

    public function test_validation_fails_when_payload_is_invalid(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $instructor = User::factory()->create(['role' => 'instructor']);

        $assignment = Assignment::query()->create([
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
            'title' => 'واجب الشبكات',
            'submission_content' => 'تقرير PDF',
            'status' => Assignment::STATUS_SUBMITTED,
        ]);

        $response = $this->actingAs($instructor)
            ->postJson(route('assignments.reviews.store', $assignment), [
                'score' => 150, // خارج النطاق 0-100
                'decision' => 'invalid_decision',
                'feedback' => 'قصير', // أقل من 5 أحرف
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['score', 'decision', 'feedback']);

        $this->assertDatabaseCount('assignment_reviews', 0);
    }

    public function test_transaction_rolls_back_review_if_assignment_update_fails(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $instructor = User::factory()->create(['role' => 'instructor']);

        $assignment = Assignment::query()->create([
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
            'title' => 'واجب أنظمة التشغيل',
            'submission_content' => 'حل التمارين',
            'status' => Assignment::STATUS_SUBMITTED,
        ]);

        // إجبار تحديث حالة المهمة على رمي استثناء لاختبار التراجع الذري (Rollback)
        DB::listen(static function ($query) use ($assignment): void {
            if (str_contains($query->sql, 'update "assignments"') || str_contains($query->sql, 'update `assignments`')) {
                throw new \RuntimeException('Simulated failure while updating assignment status');
            }
        });

        $response = $this->actingAs($instructor)
            ->postJson(route('assignments.reviews.store', $assignment), [
                'score' => 70,
                'decision' => AssignmentReview::DECISION_NEEDS_REVISION,
                'feedback' => 'يرجى تحسين معالجة التزامن في الكود.',
            ]);

        $response->assertStatus(500);

        $this->assertDatabaseCount('assignment_reviews', 0);
        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'status' => Assignment::STATUS_SUBMITTED,
        ]);
    }
}
