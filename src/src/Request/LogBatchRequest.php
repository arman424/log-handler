<?php

namespace App\Request;

use Symfony\Component\Validator\Constraints as Assert;

class LogBatchRequest
{
    /** @var LogEntry[] */
    #[Assert\NotBlank]
    #[Assert\Count(max: 1000)]
    #[Assert\Valid]
    public array $logs = [];
}
