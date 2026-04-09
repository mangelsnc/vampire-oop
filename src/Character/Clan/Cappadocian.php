<?php

declare(strict_types=1);

namespace Vampire\Character\Clan;

use Vampire\Character\Vampire;
use Vampire\Contract\Combatant;
use Vampire\Contract\Disciplined;
use Vampire\Logger\ConsoleLogger;

/**
 * Cappadocio: clan obsesionado con la muerte y la necromancia.
 *
 * Extiende Vampire (herencia) e implementa ADEMÁS Disciplined. Un
 * ejemplo de que una clase puede heredar de otra e implementar una
 * interfaz al mismo tiempo.
 */
final class Cappadocian extends Vampire implements Disciplined
{
    public function getClanName(): string
    {
        return 'Cappadocio';
    }

    public function getBattleCry(): string
    {
        return 'La muerte es solo otro maestro...';
    }

    public function getDisciplineName(): string
    {
        return 'Mortis';
    }

    public function useDiscipline(Combatant $target): int
    {
        // Mortis: daño necrótico. Tira un pool de d10 igual a la
        // estamina + 2 (dominio de la disciplina) y cuenta éxitos.
        $damage = $this->dice->rollPool($this->getAttributes()->getStamina() + 2);

        $this->logger->log(sprintf(
            '💀🌫️  %s invoca %s: una ola de muerte golpea a %s (%s).',
            ConsoleLogger::bold($this->getName()),
            ConsoleLogger::bold($this->getDisciplineName()),
            ConsoleLogger::bold($target->getName()),
            ConsoleLogger::bold((string) $damage),
        ));

        $target->takeDamage($damage);

        return $damage;
    }
}
