<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Vacancy extends Model
{
    use HasFactory;

    public const CATEGORIES = ['Administrativo', 'Comercial', 'Operacional', 'Liderança'];

    public const MODALITIES = ['Presencial', 'Híbrido', 'Remoto', 'Externo'];

    public const CONTRACTS = ['CLT', 'PJ', 'Estágio', 'Temporário'];

    protected $fillable = ['company_id', 'user_id', 'title', 'category', 'location', 'modality', 'contract_type', 'description', 'apply_url', 'is_new', 'status', 'reviewed_at', 'reviewed_by', 'review_note', 'sort_order'];

    protected function casts(): array
    {
        return [
            'status' => ApprovalStatus::class,
            'is_new' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // As candidaturas saem junto com a vaga (cascade no banco); aqui removemos os arquivos.
        static::deleting(fn (self $vacancy) => Storage::disk(JobApplication::DISK)
            ->deleteDirectory(JobApplication::resumeFolder($vacancy->id)));
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Vagas visíveis no site: aprovadas e, quando de empresa, de empresa aprovada.
     */
    /** Vagas que o usuário pode gerenciar no painel. */
    public function scopeManageableBy(Builder $query, User $user): Builder
    {
        return $query->when(! $user->canManageContent(), fn ($q) => $q->where('company_id', $user->company?->id ?? 0));
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', ApprovalStatus::Aprovada)
            ->where(fn ($q) => $q->whereNull('company_id')
                ->orWhereHas('company', fn ($c) => $c->where('status', ApprovalStatus::Aprovada)))
            ->orderBy('sort_order')
            ->orderByDesc('created_at');
    }
}
