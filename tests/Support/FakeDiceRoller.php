<?php

declare(strict_types=1);

namespace Vampire\Tests\Support;

use Vampire\Dice\DiceRoller;

/**
 * Dado falso para tests: siempre devuelve el mismo número fijo de éxitos.
 *
 * Esta clase ilustra un concepto clave del testing: los "test doubles".
 * En lugar de depender de la aleatoriedad real (y tener que fijarla
 * con mt_srand), inyectamos una implementación falsa que garantiza
 * resultados predecibles.
 *
 * Es también una demostración práctica de por qué merece la pena tener
 * una interfaz DiceRoller: podemos sustituir la implementación real
 * por esta sin que las clases de negocio se enteren.
 */
final class FakeDiceRoller implements DiceRoller
{
    public function __construct(
        private readonly int $fixedSuccesses,
    ) {
    }

    public function rollPool(int $dice): int
    {
        if ($dice <= 0) {
            return 0;
        }

        return $this->fixedSuccesses;
    }
}
