<?php

namespace App\Enums;

enum ApprovalStatus: string
{
    case Pendente = 'pendente';
    case Aprovada = 'aprovada';
    case Rejeitada = 'rejeitada';

    public function label(): string
    {
        return match ($this) {
            self::Pendente => 'Pendente',
            self::Aprovada => 'Aprovada',
            self::Rejeitada => 'Rejeitada',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pendente => 'bg-amber-100 text-amber-800',
            self::Aprovada => 'bg-emerald-100 text-emerald-800',
            self::Rejeitada => 'bg-red-100 text-red-800',
        };
    }
}
