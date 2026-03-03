<?php

namespace App\Request;

use App\Enum\LogLevels;
use Symfony\Component\Validator\Constraints as Assert;

class LogEntry
{
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $timestamp;

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Choice(choices: LogLevels::LOG_LEVELS)]
    public string $level;

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $service;

    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $message;

    /** optional */
    #[Assert\Type('array')]
    public array $context = [];

    #[Assert\Type('string')]
    public ?string $trace_id = null;
}
