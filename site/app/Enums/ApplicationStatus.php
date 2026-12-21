<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Nova = 'nova';
    case EmAnalise = 'em_analise';
    case Entrevista = 'entrevista';
    case Aprovada = 'aprovada';
    case Reprovada = 'reprovada';

    public function label(): string
    {
        return match ($this) {
            self::Nova => 'Nova',
            self::EmAnalise => 'Em análise',
            self::Entrevista => 'Entrevista',
            self::Aprovada => 'Aprovada',
            self::Reprovada => 'Não selecionada',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Nova => 'bg-sky-100 text-sky-800',
            self::EmAnalise => 'bg-amber-100 text-amber-800',
            self::Entrevista => 'bg-violet-100 text-violet-800',
            self::Aprovada => 'bg-emerald-100 text-emerald-800',
            self::Reprovada => 'bg-red-100 text-red-800',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $s) => [$s->value => $s->label()])->all();
    }
}
