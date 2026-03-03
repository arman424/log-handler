<?php

namespace App\Enum;

enum LogLevels: int
{
    case ERROR = 10;
    case WARNING = 5;
    case INFO = 1;

    public const array LOG_LEVELS = [
        'error', 'warning', 'info', 'debug', 'notice', 'alert', 'critical', 'emergency'
    ];

    public static function fromLevel(string $level): self
    {
        return match (strtolower($level)) {
            'error', 'alert', 'critical', 'emergency' => self::ERROR,
            'warning' => self::WARNING,
            default => self::INFO,
        };
    }
}
