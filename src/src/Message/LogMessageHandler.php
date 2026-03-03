<?php

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

class LogMessageHandler
{
    #[AsMessageHandler]
    public function __invoke(LogMessage $message)
    {
        // TODO Here you would process the log, e.g., index, store, etc.
    }
}

