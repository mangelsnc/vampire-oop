<?php

declare(strict_types=1);

namespace Vampire\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Vampire\Character\Attributes;

final class AttributesTest extends TestCase
{
    public function testGettersReturnConstructorValues(): void
    {
        $attributes = new Attributes(strength: 3, dexterity: 2, stamina: 4);

        self::assertSame(3, $attributes->getStrength());
        self::assertSame(2, $attributes->getDexterity());
        self::assertSame(4, $attributes->getStamina());
    }

    public function testAttributesAreImmutable(): void
    {
        $attributes = new Attributes(1, 1, 1);

        // Asignar a una propiedad readonly debe fallar en tiempo de ejecución.
        $this->expectException(\Error::class);

        /** @phpstan-ignore-next-line  Intencional: verificamos la inmutabilidad. */
        $attributes->strength = 99;
    }

    public function testRejectsNonPositiveValues(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Attributes(0, 1, 1);
    }
}
