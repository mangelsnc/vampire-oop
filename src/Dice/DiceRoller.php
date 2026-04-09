<?php

declare(strict_types=1);

namespace Vampire\Dice;

/**
 * Contrato para tirar dados en el estilo de *World of Darkness* / Vampiro.
 *
 * En White Wolf las tiradas son "pools de d10": coges N dados de 10
 * caras, los lanzas todos a la vez, y cada dado que salga 6 o más
 * cuenta como un ÉXITO. El número de éxitos (no la suma) es lo que
 * determina cómo de bien sale la acción.
 *
 * Por qué esto es una interfaz:
 *
 *  - Desacopla al resto del código de la función global `mt_rand()`.
 *    Ninguna clase de negocio vuelve a llamar a `mt_rand` directamente.
 *  - Permite inyectar un dado FALSO en los tests (un FakeDiceRoller
 *    que siempre devuelve 2 éxitos), haciendo los tests deterministas
 *    sin necesidad de `mt_srand`.
 *  - Hace EXPLÍCITA una dependencia que antes estaba oculta: si una
 *    clase necesita dados, lo dice en su constructor.
 *
 * Es uno de los ejemplos mas claros de "programar contra una interfaz,
 * no contra una implementación" en todo el proyecto.
 */
interface DiceRoller
{
    /**
     * Tira un pool de $dice dados de 10 caras y devuelve cuántos han
     * sacado 6 o más (éxitos).
     *
     * Si $dice es 0 o menor, devuelve 0 (no hay nada que tirar).
     */
    public function rollPool(int $dice): int;
}
