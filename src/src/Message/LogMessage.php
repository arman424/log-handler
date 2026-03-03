<?php

namespace App\Message;

use App\DTO\LogDTO;

class LogMessage
{
    public function __construct(
        private LogDTO $log,
        private string $batchId,
        private string $publishedAt,
        private int $retryCount = 0
    ) {}
}
