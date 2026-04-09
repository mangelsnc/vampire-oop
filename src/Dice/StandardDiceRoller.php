<?php

declare(strict_types=1);

namespace Vampire\Dice;

/**
 * Implementación real del DiceRoller usando `mt_rand`.
 *
 * Esta es la ÚNICA clase del proyecto que llama a `mt_rand`. Toda la
 * aleatoriedad del sistema pasa por aquí, lo que facilita razonar sobre
 * ella y sustituirla en tests.
 *
 * La dificultad del juego se fija en `SUCCESS_THRESHOLD = 6`: cada dado
 * que saque ese valor o más cuenta como un éxito.
 */
final class StandardDiceRoller implements DiceRoller
{
    private const int DIE_SIDES = 10;
    private const int SUCCESS_THRESHOLD = 6;

    public function rollPool(int $dice): int
    {
        if ($dice <= 0) {
            return 0;
        }

        $successes = 0;
        for ($i = 0; $i < $dice; $i++) {
            if (mt_rand(1, self::DIE_SIDES) >= self::SUCCESS_THRESHOLD) {
                $successes++;
            }
        }

        return $successes;
    }
}
