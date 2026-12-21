<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    use HasFactory;

    /** Disco privado: currículos nunca ficam acessíveis por URL pública. */
    public const DISK = 'local';

    protected $fillable = ['vacancy_id', 'name', 'email', 'phone', 'city', 'linkedin_url', 'message', 'resume_path', 'resume_name', 'status', 'notes', 'viewed_at', 'updated_by'];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'viewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(fn (self $application) => Storage::disk(self::DISK)->delete($application->resume_path));
    }

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /** Candidaturas que o usuário pode ver: equipe da consultoria vê todas; empresa, só as das suas vagas. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->canManageContent()) {
            return $query;
        }

        return $query->whereHas('vacancy', fn ($q) => $q->where('company_id', $user->company?->id ?? 0));
    }

    public static function resumeFolder(int $vacancyId): string
    {
        return 'curriculos/'.$vacancyId;
    }
}
