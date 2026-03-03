<?php

namespace App\Service\Contracts;

interface BatchIdGeneratorInterface
{
    public function generate(): string;
}

