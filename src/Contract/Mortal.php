<?php

declare(strict_types=1);

namespace Vampire\Contract;

/**
 * Contrato mínimo para cualquier ente que pueda estar vivo o muerto.
 *
 * Lo definimos como interfaz (y no dentro de Vampire) porque permite que
 * otras criaturas del juego (mortales, ghouls, licántropos...) compartan
 * este comportamiento sin heredar de la clase Vampire.
 */
interface Mortal
{
    public function isAlive(): bool;

    public function getHealth(): int;
}
