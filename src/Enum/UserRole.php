<?php

namespace App\Enum;

enum UserRole: string {
    case Administrator = 'ROLE_ADMIN';
    case User = 'ROLE_USER';

    public function getRoles(): string {
        return match ($this) {
            self::Administrator => "Administrateur-rice",
            self::User => "Utilisateur-rice",
        };
    }
}
