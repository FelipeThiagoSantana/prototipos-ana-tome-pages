<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Usuario = 'usuario';
    case Empresa = 'empresa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Usuario => 'Usuário',
            self::Empresa => 'Empresa',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $r) => [$r->value => $r->label()])->all();
    }
}
