<?php

declare(strict_types=1);

namespace Vampire\Tests;

use PHPUnit\Framework\TestCase;
use Vampire\Character\Attributes;
use Vampire\Character\Clan\Brujah;
use Vampire\Character\Clan\Cappadocian;
use Vampire\Character\Human;
use Vampire\Combat\Duel;
use Vampire\Contract\Combatant;
use Vampire\Dice\DiceRoller;
use Vampire\Logger\ConsoleLogger;
use Vampire\Tests\Support\FakeDiceRoller;

final class DuelTest extends TestCase
{
    public function testDuelProducesOneWinnerAndOneLoser(): void
    {
        // Con 2 éxitos fijos por tirada, el combate es determinista y
        // avanza: cada golpe quita 2 HP (o más, con bonus de Brujah).
        $dice   = new FakeDiceRoller(2);
        $logger = $this->silentLogger();

        $lucien = new Cappadocian('Lucien', new Attributes(3, 2, 4), 20, $logger, $dice);
        $ragnar = new Brujah('Ragnar', new Attributes(4, 3, 3), 20, $logger, $dice);

        $duel = new Duel($lucien, $ragnar, $logger, $dice);
        $winner = $duel->fight();

        self::assertTrue($winner->isAlive(), 'El ganador debe seguir vivo.');

        $loser = $winner === $lucien ? $ragnar : $lucien;
        self::assertFalse($loser->isAlive(), 'El perdedor debe haber muerto.');
    }

    public function testDuelWorksWithANonVampireCombatant(): void
    {
        // Demostración de polimorfismo: Duel no tiene ninguna referencia
        // a Vampire ni a Human, solo a Combatant. Pasarle un humano
        // (que no hereda de Vampire) debe funcionar exactamente igual.
        $dice   = new FakeDiceRoller(3);
        $logger = $this->silentLogger();

        $vampiro = new Brujah('Ragnar', new Attributes(4, 3, 3), 20, $logger, $dice);
        $mortal  = new Human('Sir Aldric', new Attributes(3, 3, 2), 12, $logger, $dice);

        self::assertInstanceOf(Combatant::class, $mortal);

        $duel = new Duel($vampiro, $mortal, $logger, $dice);
        $winner = $duel->fight();

        self::assertTrue($winner->isAlive());
        // Con éxitos constantes el Brujah pega más fuerte que el mortal.
        self::assertSame($vampiro, $winner);
        self::assertFalse($mortal->isAlive());
    }

    private function silentLogger(): ConsoleLogger
    {
        return new class extends ConsoleLogger {
            public function log(string $message): void {}
            public function announce(string $message): void {}
        };
    }
}
