<?php
namespace App\Tests\Integration\Controller;

use App\DTO\LogDTO;
use App\Enum\LogLevels;
use App\Service\Contracts\LogPublisherInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class LogIngestionControllerTest extends WebTestCase
{
    public function testValidRequestPublishesLogAndReturns202(): void
    {
        $client = static::createClient();
        $mockPublisher = $this->getMockBuilder(LogPublisherInterface::class)
            ->getMock();

        $mockPublisher->expects($this->once())
            ->method('publish')
            ->with(
                $this->isInstanceOf(LogDTO::class),
                $this->isInstanceOf(LogLevels::class),
                $this->anything(),
            );

        $client->getContainer()->set(LogPublisherInterface::class, $mockPublisher);
        $payload = [
            'logs' => [
                [
                    'timestamp' => '2026-03-03T10:30:45Z',
                    'level' => 'error',
                    'service' => 'auth-service',
                    'message' => 'User authentication failed',
                    'context' => ['user_id' => 123],
                    'trace_id' => 'abc123def456'
                ]
            ]
        ];
        $client->request('POST', '/api/logs/ingest', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($payload));
        $this->assertEquals(202, $client->getResponse()->getStatusCode());
        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('accepted', $data['status']);
        $this->assertEquals(1, $data['logsCount']);
        $this->assertArrayHasKey('batchId', $data);
    }

    public function testInvalidLogLevelReturns400(): void
    {
        $client = static::createClient();
        $payload = [
            'logs' => [
                [
                    'timestamp' => '2026-03-03T10:30:45Z',
                    'level' => 'invalid',
                    'service' => 'auth-service',
                    'message' => 'User authentication failed'
                ]
            ]
        ];
        $client->request('POST', '/api/logs/ingest', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($payload));
        $this->assertEquals(400, $client->getResponse()->getStatusCode());
        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('error', $data['status']);
        $this->assertArrayHasKey('errors', $data);
    }
}
