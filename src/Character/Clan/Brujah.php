<?php

declare(strict_types=1);

namespace Vampire\Character\Clan;

use Vampire\Character\Vampire;
use Vampire\Contract\Combatant;
use Vampire\Contract\Disciplined;
use Vampire\Logger\ConsoleLogger;

/**
 * Brujah: clan de guerreros, rebeldes e impulsivos.
 *
 * Este clan es el mejor ejemplo para ilustrar el OVERRIDE de un método
 * protected de la clase base: redefinimos calculateDamage() para que
 * la fuerza pese mucho más que la estamina, y usamos parent::
 * explícitamente para enseñar esa sintaxis.
 */
final class Brujah extends Vampire implements Disciplined
{
    public function getClanName(): string
    {
        return 'Brujah';
    }

    public function getBattleCry(): string
    {
        return '¡Libertad o muerte verdadera!';
    }

    public function getDisciplineName(): string
    {
        return 'Potencia';
    }

    public function useDiscipline(Combatant $target): int
    {
        // Potencia: un golpe sobrehumano. Pool = fuerza * 2, y cada
        // éxito cuenta como 2 de daño (el golpe es demoledor).
        $damage = $this->dice->rollPool($this->getAttributes()->getStrength() * 2) * 2;

        $this->logger->log(sprintf(
            '💪⚡ %s canaliza %s y lanza un golpe devastador contra %s (%s).',
            ConsoleLogger::bold($this->getName()),
            ConsoleLogger::bold($this->getDisciplineName()),
            ConsoleLogger::bold($target->getName()),
            ConsoleLogger::bold((string) $damage),
        ));

        $target->takeDamage($damage);

        return $damage;
    }

    /**
     * Override del método base.
     *
     * Los Brujah golpean más fuerte que un vampiro "medio": sumamos el
     * resultado base (parent::calculateDamage) y añadimos un extra
     * proporcional a su fuerza.
     */
    protected function calculateDamage(): int
    {
        $baseDamage = parent::calculateDamage();
        $brujahBonus = intdiv($this->getAttributes()->getStrength(), 2);

        return $baseDamage + $brujahBonus;
    }
}
