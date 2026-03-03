<?php
namespace App\Tests\Unit\Service;

use App\Service\BatchIdGeneratorService;
use PHPUnit\Framework\TestCase;

class BatchIdGeneratorServiceTest extends TestCase
{
    public function testBatchIdIsUnique(): void
    {
        $generator = new BatchIdGeneratorService();
        $ids = [];
        for ($i = 0; $i < 100; $i++) {
            $id = $generator->generate();
            $this->assertStringStartsWith('batch_', $id);
            $this->assertNotContains($id, $ids);
            $ids[] = $id;
        }
    }
}

