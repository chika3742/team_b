<?php

namespace App\Actions;

class GenerateTemporaryPassword
{
    private const int LENGTH = 8;

    /**
     * Lowercase letters and digits without the ones that look alike on paper (0, o, 1, l, i).
     */
    private const string CHARACTERS = 'abcdefghjkmnpqrstuvwxyz23456789';

    /**
     * Generate a temporary password that is easy to copy by hand.
     */
    public function __invoke(): string
    {
        $password = '';

        for ($i = 0; $i < self::LENGTH; $i++) {
            $password .= self::CHARACTERS[random_int(0, strlen(self::CHARACTERS) - 1)];
        }

        return $password;
    }
}
