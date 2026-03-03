<?php

namespace App\Service;

use App\DTO\LogDTO;
use App\DTO\LogIngestResultDTO;
use App\Enum\LogLevels;
use App\Request\LogBatchRequest;
use App\Service\Contracts\BatchIdGeneratorInterface;
use App\Service\Contracts\LogPublisherInterface;

class LogIngestService
{
    public function __construct(
        private readonly LogPublisherInterface $publisher,
        private readonly BatchIdGeneratorInterface $batchIdGenerator
    ) {}

    public function __invoke(LogBatchRequest $requestDto): LogIngestResultDTO
    {
        $batchId = $this->batchIdGenerator->generate();

        $logsCount = 0;
        foreach ($requestDto->logs as $logEntry) {
            $logDTO = new LogDTO(
                $logEntry->timestamp,
                $logEntry->level,
                $logEntry->service,
                $logEntry->message,
                $logEntry->context ?? [],
                $logEntry->trace_id ?? null
            );
            $priority = LogLevels::fromLevel($logEntry->level);
            $this->publisher->publish($logDTO, $priority, $batchId);
            $logsCount++;
        }

        return new LogIngestResultDTO('accepted', $batchId, $logsCount);
    }
}
