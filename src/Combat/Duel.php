<?php

declare(strict_types=1);

namespace Vampire\Combat;

use Vampire\Character\Vampire;
use Vampire\Contract\Combatant;
use Vampire\Contract\Disciplined;
use Vampire\Dice\DiceRoller;
use Vampire\Logger\ConsoleLogger;

/**
 * Orquesta un combate por turnos entre dos Combatant.
 *
 * Puntos didácticos:
 *  - POLIMORFISMO: Duel no conoce ni Vampire ni los clanes concretos.
 *    Trabaja contra la interfaz Combatant, así que serviría para
 *    cualquier criatura que la implemente.
 *  - instanceof con interfaces: preguntamos si el atacante es
 *    "Disciplined" para decidir si puede usar su disciplina especial.
 *  - Single Responsibility: esta clase solo gestiona el bucle del
 *    combate. El cálculo de daño vive en Vampire / subclases; la
 *    escritura por pantalla, en ConsoleLogger.
 */
final readonly class Duel
{
    private const int MAX_ROUNDS = 50;

    /**
     * Dados que el atacante tira para decidir si usa su disciplina en
     * este turno. Si saca al menos un éxito, la usa.
     */
    private const int DISCIPLINE_DECISION_POOL = 2;

    public function __construct(
        private Combatant $fighterA,
        private Combatant $fighterB,
        private ConsoleLogger $logger,
        private DiceRoller $dice,
    ) {
    }

    /**
     * Ejecuta el combate y devuelve al ganador (último en pie).
     */
    public function fight(): Combatant
    {
        $this->announceOpening();

        $attacker = $this->fighterA;
        $defender = $this->fighterB;

        for ($round = 1; $round <= self::MAX_ROUNDS; $round++) {
            if (!$attacker->isAlive() || !$defender->isAlive()) {
                break;
            }

            $this->logger->announce("Ronda {$round}");
            $this->performTurn($attacker, $defender);

            // Intercambia roles para el siguiente turno.
            [$attacker, $defender] = [$defender, $attacker];
        }

        return $this->resolveWinner();
    }

    private function announceOpening(): void
    {
        $this->logger->announce(sprintf(
            '⚔️  Duelo a muerte: %s vs %s ⚔️',
            $this->fighterA->getName(),
            $this->fighterB->getName(),
        ));

        $this->shoutBattleCry($this->fighterA);
        $this->shoutBattleCry($this->fighterB);
    }

    private function shoutBattleCry(Combatant $fighter): void
    {
        // Solo los vampiros tienen grito de batalla. Usamos instanceof
        // porque getBattleCry() está declarado en la clase Vampire: le
        // preguntamos al objeto "¿eres un Vampire?" y, si lo es, PHP
        // sabe a partir de aquí que el método existe.
        if ($fighter instanceof Vampire) {
            $this->logger->log(sprintf(
                '📣 %s grita: "%s"',
                ConsoleLogger::bold($fighter->getName()),
                $fighter->getBattleCry(),
            ));
        }
    }

    private function performTurn(Combatant $attacker, Combatant $defender): void
    {
        if ($this->shouldUseDiscipline($attacker)) {
            /** @var Disciplined $attacker */
            $attacker->useDiscipline($defender);
            return;
        }

        $attacker->attack($defender);
    }

    private function shouldUseDiscipline(Combatant $attacker): bool
    {
        if (!$attacker instanceof Disciplined) {
            return false;
        }

        // El atacante decide usar disciplina si consigue al menos un
        // éxito en un pool corto. Así toda la aleatoriedad del sistema
        // pasa por el mismo DiceRoller: sin mt_rand escondido.
        return $this->dice->rollPool(self::DISCIPLINE_DECISION_POOL) >= 1;
    }

    private function resolveWinner(): Combatant
    {
        if ($this->fighterA->isAlive() && !$this->fighterB->isAlive()) {
            return $this->fighterA;
        }

        if ($this->fighterB->isAlive() && !$this->fighterA->isAlive()) {
            return $this->fighterB;
        }

        // Empate técnico (ambos vivos tras MAX_ROUNDS, o ambos caídos).
        // En este ejemplo sencillo devolvemos al que tenga más HP.
        return $this->fighterA->getHealth() >= $this->fighterB->getHealth()
            ? $this->fighterA
            : $this->fighterB;
    }
}
