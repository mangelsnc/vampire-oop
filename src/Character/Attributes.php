<?php

declare(strict_types=1);

namespace Vampire\Character;

use InvalidArgumentException;

/**
 * Value Object que agrupa los atributos físicos básicos de un vampiro.
 *
 * Demuestra varios conceptos:
 *  - Promoción de propiedades en el constructor (PHP 8+).
 *  - Propiedades "readonly": una vez creado el objeto, sus valores no
 *    pueden cambiar. Es inmutable por diseño.
 *  - Solo hay getters, no setters: encapsulamos el estado.
 */
final readonly class Attributes
{
    public function __construct(
        private int $strength,
        private int $dexterity,
        private int $stamina,
    ) {
        $this->guardPositive('strength', $strength);
        $this->guardPositive('dexterity', $dexterity);
        $this->guardPositive('stamina', $stamina);
    }

    public function getStrength(): int
    {
        return $this->strength;
    }

    public function getDexterity(): int
    {
        return $this->dexterity;
    }

    public function getStamina(): int
    {
        return $this->stamina;
    }

    private function guardPositive(string $name, int $value): void
    {
        if ($value < 1) {
            throw new InvalidArgumentException(
                sprintf('El atributo "%s" debe ser al menos 1, recibido %d.', $name, $value)
            );
        }
    }
}
