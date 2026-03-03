<?php
namespace App\Tests\Unit;

use App\Request\LogBatchRequest;
use App\Request\LogEntry;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

class LogValidationTest extends TestCase
{
    private $validator;

    protected function setUp(): void
    {
        $this->validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();
    }

    public function testValidLogEntry(): void
    {
        $entry = new LogEntry();
        $entry->timestamp = '2026-03-03T10:30:45Z';
        $entry->level = 'error';
        $entry->service = 'auth-service';
        $entry->message = 'User authentication failed';
        $violations = $this->validator->validate($entry);
        $this->assertCount(0, $violations);
    }

    public function testInvalidLogLevel(): void
    {
        $entry = new LogEntry();
        $entry->timestamp = '2026-03-03T10:30:45Z';
        $entry->level = 'invalid';
        $entry->service = 'auth-service';
        $entry->message = 'User authentication failed';
        $violations = $this->validator->validate($entry);
        $this->assertGreaterThan(0, count($violations));
    }

    public function testMissingRequiredFields(): void
    {
        $entry = new LogEntry();
        $violations = $this->validator->validate($entry);
        $this->assertGreaterThan(0, count($violations));
    }

    public function testBatchSizeLimit(): void
    {
        $batch = new LogBatchRequest();
        $entry = new LogEntry();
        $entry->timestamp = '2026-03-03T10:30:45Z';
        $entry->level = 'error';
        $entry->service = 'auth-service';
        $entry->message = 'msg';
        $batch->logs = array_fill(0, 1001, $entry);
        $violations = $this->validator->validate($batch);
        $this->assertGreaterThan(0, count($violations));
    }
}

