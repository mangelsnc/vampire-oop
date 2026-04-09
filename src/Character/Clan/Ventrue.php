<?php

declare(strict_types=1);

namespace Vampire\Character\Clan;

use Vampire\Character\Vampire;
use Vampire\Contract\Combatant;
use Vampire\Contract\Disciplined;
use Vampire\Logger\ConsoleLogger;

/**
 * Ventrue: clan noble, líder natural, dominador.
 *
 * Su disciplina clásica es "Dominación", que sirve para doblegar la
 * voluntad del objetivo. Aquí la modelamos como un golpe psíquico que
 * depende más de la destreza (foco mental) que de la fuerza bruta.
 */
final class Ventrue extends Vampire implements Disciplined
{
    public function getClanName(): string
    {
        return 'Ventrue';
    }

    public function getBattleCry(): string
    {
        return 'Arrodíllate ante tu señor.';
    }

    public function getDisciplineName(): string
    {
        return 'Dominación';
    }

    public function useDiscipline(Combatant $target): int
    {
        // Dominación: pool de d10 igual a la destreza + 2 (nivel de la
        // disciplina). El daño representa la tensión psíquica infligida.
        $damage = $this->dice->rollPool($this->getAttributes()->getDexterity() + 2);

        $this->logger->log(sprintf(
            '👑🧠 %s usa %s y quiebra la voluntad de %s (%s).',
            ConsoleLogger::bold($this->getName()),
            ConsoleLogger::bold($this->getDisciplineName()),
            ConsoleLogger::bold($target->getName()),
            ConsoleLogger::bold((string) $damage),
        ));

        $target->takeDamage($damage);

        return $damage;
    }
}
