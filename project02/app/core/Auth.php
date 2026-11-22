<?php
class Auth
{
    public static function login(string $type, array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'type' => $type,
            'id' => $type === 'member' ? $user['member_id'] : $user['staff_id'],
            'name' => $type === 'member' ? $user['first_name'] : $user['full_name'],
            'role' => $type === 'member' ? 'member' : $user['role'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isMember(): bool
    {
        return (self::user()['type'] ?? '') === 'member';
    }

    public static function isStaff(string $role = 'worker'): bool
    {
        $u = self::user();
        if (($u['type'] ?? '') !== 'staff') {
            return false;
        }
        return $role === 'worker' || $u['role'] === 'manager';
    }

    public static function tooManyAttempts(): bool
    {
        $a = $_SESSION['login_attempts'] ?? ['count' => 0, 'since' => time()];
        if (time() - $a['since'] > 300) {
            unset($_SESSION['login_attempts']);
            return false;
        }
        return $a['count'] >= 5;
    }

    public static function failedAttempt(): void
    {
        $a = $_SESSION['login_attempts'] ?? ['count' => 0, 'since' => time()];
        $a['count']++;
        $_SESSION['login_attempts'] = $a;
    }
}
