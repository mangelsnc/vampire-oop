<?php

declare(strict_types=1);

namespace Vampire\Tests;

use PHPUnit\Framework\TestCase;
use Vampire\Character\Attributes;
use Vampire\Character\Clan\Brujah;
use Vampire\Character\Clan\Cappadocian;
use Vampire\Contract\Combatant;
use Vampire\Dice\DiceRoller;
use Vampire\Logger\ConsoleLogger;
use Vampire\Tests\Support\FakeDiceRoller;

final class VampireCombatTest extends TestCase
{
    public function testTakeDamageReducesHealthAndKillsAtZero(): void
    {
        $cappadocian = new Cappadocian(
            'Lucien',
            new Attributes(2, 2, 2),
            maxHealth: 10,
            logger: $this->silentLogger(),
            dice: $this->fixedDice(0),
        );

        self::assertTrue($cappadocian->isAlive());
        self::assertSame(10, $cappadocian->getHealth());

        $cappadocian->takeDamage(4);
        self::assertSame(6, $cappadocian->getHealth());
        self::assertTrue($cappadocian->isAlive());

        $cappadocian->takeDamage(100);
        self::assertSame(0, $cappadocian->getHealth());
        self::assertFalse($cappadocian->isAlive());
    }

    public function testAttackIsPolymorphicThroughCombatantInterface(): void
    {
        // Con un FakeDiceRoller fijo a 2 éxitos, todo ataque tirará
        // exactamente el daño que nosotros elijamos. El test deja de
        // depender de mt_srand.
        $dice = $this->fixedDice(2);

        $attacker = new Brujah('Ragnar', new Attributes(4, 3, 3), 20, $this->silentLogger(), $dice);
        $target   = new Cappadocian('Lucien', new Attributes(2, 2, 4), 20, $this->silentLogger(), $dice);

        // El bucle de combate solo conoce "Combatant": cualquier clan
        // debería encajar por polimorfismo.
        $combatant = $attacker;
        self::assertInstanceOf(Combatant::class, $combatant);

        $damage = $combatant->attack($target);

        self::assertGreaterThan(0, $damage);
        self::assertSame(20 - $damage, $target->getHealth());
    }

    private function silentLogger(): ConsoleLogger
    {
        return new class extends ConsoleLogger {
            public function log(string $message): void {}
            public function announce(string $message): void {}
        };
    }

    private function fixedDice(int $successes): DiceRoller
    {
        return new FakeDiceRoller($successes);
    }
}
