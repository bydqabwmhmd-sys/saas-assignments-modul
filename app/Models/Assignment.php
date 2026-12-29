<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $student_id
 * @property int $instructor_id
 * @property string $title
 * @property string|null $submission_content
 * @property string $status
 */
class Assignment extends Model
{
    /** @use HasFactory<\Database\Factories\AssignmentFactory> */
    use HasFactory;

    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_NEEDS_REVISION = 'needs_revision';
    public const STATUS_APPROVED = 'approved';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'instructor_id',
        'title',
        'submission_content',
        'status',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * @return HasMany<AssignmentReview, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(AssignmentReview::class);
    }

    /**
     * @return HasOne<AssignmentReview, $this>
     */
    public function latestReview(): HasOne
    {
        return $this->hasOne(AssignmentReview::class)->latestOfMany();
    }
}
