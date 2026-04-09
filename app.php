<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Vampire\Character\Attributes;
use Vampire\Character\Clan\Cappadocian;
use Vampire\Character\Human;
use Vampire\Character\Vampire;
use Vampire\Combat\Duel;
use Vampire\Dice\StandardDiceRoller;
use Vampire\Logger\ConsoleLogger;

// Semilla fija: cada ejecución reproduce exactamente el mismo combate.
// Así el alumno puede razonar sobre la salida sin sorpresas. Toda la
// aleatoriedad del sistema pasa por StandardDiceRoller, que es quien
// internamente llama a mt_rand.
mt_srand(1348);

$logger = new ConsoleLogger();
$dice   = new StandardDiceRoller();

// Un vampiro milenario del clan de la muerte.
$lucien = new Cappadocian(
    name: 'Lucien',
    attributes: new Attributes(strength: 3, dexterity: 2, stamina: 4),
    maxHealth: 20,
    logger: $logger,
    dice: $dice,
);

// Un simple mortal armado. Observa que Human NO hereda de Vampire,
// pero implementa la misma interfaz Combatant: Duel no distingue entre
// uno y otro — eso es polimorfismo en acción.
$cazador = new Human(
    name: 'Sir Aldric',
    attributes: new Attributes(strength: 3, dexterity: 3, stamina: 2),
    maxHealth: 12,
    logger: $logger,
    dice: $dice,
);

$duel = new Duel($lucien, $cazador, $logger, $dice);
$winner = $duel->fight();

$clanLabel = $winner instanceof Vampire ? $winner->getClanName() : 'mortal';

$logger->announce(sprintf(
    '🏆 GANADOR: %s (%s) con %d HP restantes. 🏆',
    $winner->getName(),
    $clanLabel,
    $winner->getHealth(),
));
