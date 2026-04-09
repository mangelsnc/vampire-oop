<?php

declare(strict_types=1);

namespace Vampire\Character;

use Vampire\Contract\Combatant;
use Vampire\Dice\DiceRoller;
use Vampire\Logger\ConsoleLogger;

/**
 * Un simple mortal: un humano de la Edad Oscura.
 *
 * Esta clase es clave para entender el POLIMORFISMO del proyecto:
 *
 *  - NO hereda de Vampire. No es "un tipo de vampiro más débil": es
 *    una criatura completamente distinta.
 *  - SÍ implementa Combatant (y por tanto Mortal), así que cumple el
 *    mismo contrato que cualquier vampiro.
 *  - Gracias a eso, la clase Duel puede enfrentarlo contra un Brujah
 *    o un Cappadocio sin cambiar una sola línea de código.
 *
 * Compara esta clase con Vampire: son dos implementaciones totalmente
 * independientes de la misma interfaz. Eso es exactamente lo que
 * significa "programar contra una interfaz, no contra una implementación".
 *
 * Decisiones de diseño:
 *  - No es abstracta: un humano es "algo concreto", no una categoría.
 *  - No implementa Disciplined: los mortales no tienen disciplinas.
 *    Duel lo detectará con instanceof y simplemente no intentará usar
 *    ninguna sobre él (ni que él las use).
 *  - Es mucho más frágil que un vampiro: menos HP, menos daño, y no
 *    entra en frenesí. Así el combate refleja bien el flavor.
 */
final class Human implements Combatant
{
    private int $health;

    public function __construct(
        private readonly string $name,
        private readonly Attributes $attributes,
        private readonly int $maxHealth,
        private readonly ConsoleLogger $logger,
        private readonly DiceRoller $dice,
    ) {
        $this->health = $maxHealth;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAttributes(): Attributes
    {
        return $this->attributes;
    }

    public function getHealth(): int
    {
        return $this->health;
    }

    public function getMaxHealth(): int
    {
        return $this->maxHealth;
    }

    public function isAlive(): bool
    {
        return $this->health > 0;
    }

    public function attack(Combatant $target): int
    {
        $damage = $this->calculateDamage();

        $this->logger->log(sprintf(
            '🧑‍🌾⚔️  %s (mortal) golpea a %s con su acero e inflige %s de daño.',
            ConsoleLogger::bold($this->name),
            ConsoleLogger::bold($target->getName()),
            ConsoleLogger::bold((string) $damage),
        ));

        // Paso de mensajes: el ataque lo resuelve el objetivo.
        $target->takeDamage($damage);

        return $damage;
    }

    public function takeDamage(int $amount): void
    {
        $this->health = max(0, $this->health - $amount);

        $this->logger->log(sprintf(
            '🩸 %s recibe %d de daño (❤️ %s HP).',
            ConsoleLogger::bold($this->name),
            $amount,
            ConsoleLogger::bold($this->health . '/' . $this->maxHealth),
        ));

        if (!$this->isAlive()) {
            $this->logger->announce(sprintf('⚰️  %s ha muerto.', ConsoleLogger::bold($this->name)));
        }
    }

    /**
     * Los mortales pegan más flojo que los vampiros: el pool es solo
     * la fuerza, sin la estamina. Tiran menos dados, así que suelen
     * conseguir menos éxitos.
     */
    private function calculateDamage(): int
    {
        return $this->dice->rollPool($this->attributes->getStrength());
    }
}
