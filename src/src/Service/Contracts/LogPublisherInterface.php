<?php

namespace App\Service\Contracts;

use App\DTO\LogDTO;
use App\Enum\LogLevels;

interface LogPublisherInterface
{
    public function publish(LogDTO $logDTO, LogLevels $priority, string $batchId): void;
}
