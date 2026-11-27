<?php

namespace App\Support;

/**
 * Mock authentication (mirrors stores/auth.ts).
 *
 * Login accepts ANY non-empty email/password — there is a suggested demo
 * seller account (vendedor@market.com / demo123) shown on the login screen,
 * but login never fails for non-empty credentials.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'vendedor@market.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * Returns a session-user array for any non-empty credentials.
     *
     * @return array{id:int,name:string,email:string,role:string,store:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?? 'Vendedor';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Vendedor';
        $name = $isDemo ? 'Rafael Lima' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Vendedor',
            'store' => 'TechnoHub',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Vendedor',
            'store' => '',
        ];
    }
}
