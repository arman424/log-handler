<?php

namespace App\Service;

use App\Service\Contracts\LogPublisherInterface;
use DateTimeImmutable;
use Symfony\Component\Messenger\Bridge\Amqp\Transport\AmqpStamp;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use App\Message\LogMessage;
use App\DTO\LogDTO;
use Symfony\Component\Messenger\Envelope;
use App\Enum\LogLevels;

class LogPublisherService implements LogPublisherInterface
{
    public function __construct(
        private MessageBusInterface $bus,
        private string $routingKey
    ) {}

    /**
     * @throws ExceptionInterface
     */
    public function publish(LogDTO $logDTO, LogLevels $priority, string $batchId): void
    {
        $publishedAt = new DateTimeImmutable()->format(DATE_ATOM);

        $envelope = new Envelope(
            new LogMessage($logDTO, $batchId, $publishedAt)
        )
            ->with(new AmqpStamp($this->routingKey, 0, ['priority' => $priority->value]));

        $this->bus->dispatch($envelope);
    }
}
