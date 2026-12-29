<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $assignment_id
 * @property int $reviewer_id
 * @property int $score
 * @property string $decision
 * @property string $feedback
 */
class AssignmentReview extends Model
{
    /** @use HasFactory<\Database\Factories\AssignmentReviewFactory> */
    use HasFactory;

    public const DECISION_APPROVED = 'approved';
    public const DECISION_NEEDS_REVISION = 'needs_revision';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'assignment_id',
        'reviewer_id',
        'score',
        'decision',
        'feedback',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Assignment, $this>
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
