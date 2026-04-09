<?php

declare(strict_types=1);

namespace Vampire\Contract;

/**
 * Contrato para criaturas capaces de invocar una "Disciplina".
 *
 * En el mundo de Vampiro, cada clan domina disciplinas distintas
 * (Mortis, Potencia, Dominación...). Modelarlo como interfaz separada
 * permite que una subclase de Vampire decida si la implementa o no,
 * y que el código cliente (p.ej. Duel) pregunte con instanceof.
 */
interface Disciplined
{
    public function getDisciplineName(): string;

    /**
     * Usa la disciplina sobre el objetivo y devuelve el daño (o efecto
     * traducido a HP) resultante.
     */
    public function useDiscipline(Combatant $target): int;
}
