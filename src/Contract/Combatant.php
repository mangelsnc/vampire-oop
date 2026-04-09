<?php

declare(strict_types=1);

namespace Vampire\Contract;

/**
 * Representa a cualquier criatura que puede participar en un combate.
 *
 * Hereda de Mortal para reforzar la idea de que un combatiente tiene
 * salud y puede morir. Mostrar que una interfaz puede extender a otra
 * es uno de los objetivos didácticos de esta interfaz.
 */
interface Combatant extends Mortal
{
    public function getName(): string;

    /**
     * Realiza un ataque básico contra el objetivo.
     *
     * Devuelve el daño infligido. Internamente debe llamar a
     * $target->takeDamage($daño) — es un ejemplo claro de "paso de
     * mensajes" entre objetos.
     */
    public function attack(Combatant $target): int;

    public function takeDamage(int $amount): void;
}
