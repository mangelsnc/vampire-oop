<?php

declare(strict_types=1);

namespace Vampire\Logger;

/**
 * Logger minimalista que escribe mensajes por la salida estándar.
 *
 * Tiene una única responsabilidad: dar formato y escribir líneas de log.
 * Lo pasamos por constructor a las clases que lo necesitan (inyección de
 * dependencias) para poder, en un futuro, cambiarlo por otro logger sin
 * tocar el resto del código.
 */
class ConsoleLogger
{
    private const string ANSI_BOLD = "\033[1m";
    private const string ANSI_RESET = "\033[0m";

    public function log(string $message): void
    {
        echo '⚔️  ' . $message . PHP_EOL;
    }

    public function announce(string $message): void
    {
        echo PHP_EOL . '🩸 ' . self::bold($message) . ' 🩸' . PHP_EOL;
    }

    /**
     * Envuelve un texto en códigos ANSI de negrita.
     *
     * Lo exponemos como método estático para que cualquier clase que
     * use el logger pueda marcar partes concretas de sus mensajes
     * (nombres, daños, HP...) sin duplicar los códigos de escape.
     */
    public static function bold(string $text): string
    {
        return self::ANSI_BOLD . $text . self::ANSI_RESET;
    }
}
