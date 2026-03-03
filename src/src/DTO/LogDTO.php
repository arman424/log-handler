<?php

namespace App\DTO;

class LogDTO
{
    public function __construct(
        private readonly string $timestamp,
        private readonly string $level,
        private readonly string $service,
        private readonly string $message,
        private readonly array $context = [],
        private readonly ?string $trace_id = null,
    ) {}
}
