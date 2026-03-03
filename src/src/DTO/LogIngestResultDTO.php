<?php

namespace App\DTO;

class LogIngestResultDTO
{
    public function __construct(
        public readonly string $status,
        public readonly string $batchId,
        public readonly int $logsCount
    ) {}
}
