<?php
namespace App\Service;

use App\Service\Contracts\BatchIdGeneratorInterface;

class BatchIdGeneratorService implements BatchIdGeneratorInterface
{
    public function generate(): string
    {
        return 'batch_' . bin2hex(random_bytes(16));
    }
}

