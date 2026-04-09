<?php

declare(strict_types=1);

namespace Vampire\Character;

use Vampire\Contract\Combatant;
use Vampire\Dice\DiceRoller;
use Vampire\Logger\ConsoleLogger;

/**
 * Clase base abstracta de todos los vampiros del juego.
 *
 * Conceptos que ilustra esta clase:
 *  - Clase abstracta: no se puede instanciar directamente (new Vampire(...)
 *    daría error). Obliga a crear una subclase concreta de un clan.
 *  - Implementación de una interfaz (Combatant), que a su vez extiende
 *    Mortal: la clase debe proporcionar todos los métodos de ambas.
 *  - Visibilidades:
 *      * public    -> API que el resto del código puede usar.
 *      * protected -> accesible desde esta clase y sus subclases.
 *      * private   -> accesible SOLO desde esta clase.
 *  - Getters (get*), issers (is*), y un setter controlado (enterFrenzy).
 *  - Paso de mensajes: attack() llama a $target->takeDamage().
 *  - Método protected "template" (calculateDamage) que las subclases
 *    pueden sobreescribir para personalizar su estilo de combate.
 */
abstract class Vampire implements Combatant
{
    /**
     * Propiedad privada: solo esta clase puede leerla o modificarla.
     * Se expone al exterior mediante el isser isFrenzied().
     */
    private bool $frenzied = false;

    protected int $health;

    public function __construct(
        protected readonly string $name,
        protected readonly Attributes $attributes,
        protected readonly int $maxHealth,
        protected readonly ConsoleLogger $logger,
        protected readonly DiceRoller $dice,
    ) {
        $this->health = $maxHealth;
    }

    // -------------------------------------------------------------
    //  Métodos abstractos: cada clan DEBE implementarlos a su manera.
    // -------------------------------------------------------------

    abstract public function getClanName(): string;

    abstract public function getBattleCry(): string;

    // -------------------------------------------------------------
    //  Getters / issers
    // -------------------------------------------------------------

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

    public function isFrenzied(): bool
    {
        return $this->frenzied;
    }

    // -------------------------------------------------------------
    //  Comportamiento de combate
    // -------------------------------------------------------------

    public function attack(Combatant $target): int
    {
        $damage = $this->calculateDamage();

        $this->logger->log(sprintf(
            '🧛 %s (%s) ataca a %s infligiendo %s de daño. 💥',
            ConsoleLogger::bold($this->name),
            $this->getClanName(),
            ConsoleLogger::bold($target->getName()),
            ConsoleLogger::bold((string) $damage),
        ));

        // Paso de mensajes: le decimos al objetivo que reciba el daño.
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
            $this->logger->announce(sprintf('💀 %s ha sido destruido.', ConsoleLogger::bold($this->name)));
            return;
        }

        // Si baja de un tercio de vida, entra en frenesí. Ejemplo de
        // escritura controlada de una propiedad privada desde dentro.
        if (!$this->frenzied && $this->health <= intdiv($this->maxHealth, 3)) {
            $this->enterFrenzy();
        }
    }

    /**
     * Cálculo base del daño: tira un pool de d10 igual a
     * (fuerza + estamina) y cuenta éxitos. Si está en frenesí, suma
     * un dado extra al pool.
     *
     * Lo dejamos "protected" para que las subclases (p.ej. Brujah)
     * puedan sobreescribirlo. No es "private" precisamente para eso.
     */
    protected function calculateDamage(): int
    {
        $pool = $this->attributes->getStrength() + $this->attributes->getStamina();
        if ($this->frenzied) {
            $pool++;
        }

        return $this->dice->rollPool($pool);
    }

    /**
     * Setter controlado: no exponemos $this->frenzied vía "setFrenzied"
     * porque no queremos que cualquier código externo lo active. En su
     * lugar, ofrecemos una acción semántica.
     */
    private function enterFrenzy(): void
    {
        $this->frenzied = true;
        $this->logger->log(sprintf('😤🔥 %s entra en %s!', ConsoleLogger::bold($this->name), ConsoleLogger::bold('FRENESÍ')));
    }
}
