<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $role
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isInstructor(): bool
    {
        return $this->role === 'instructor';
    }

    /**
     * @return HasMany<Assignment, $this>
     */
    public function submittedAssignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'student_id');
    }

    /**
     * @return HasMany<Assignment, $this>
     */
    public function assignedReviews(): HasMany
    {
        return $this->hasMany(Assignment::class, 'instructor_id');
    }

    /**
     * @return HasMany<AssignmentReview, $this>
     */
    public function reviewsGiven(): HasMany
    {
        return $this->hasMany(AssignmentReview::class, 'reviewer_id');
    }
}
