<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Service\LogIngestService;
use App\Request\LogBatchRequest;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class LogIngestionController extends AbstractController
{
    public function __construct(
        private readonly LogIngestService $ingestService
    ) {}

    #[Route('/api/logs/ingest', methods: ['POST'])]
    public function __invoke(
        #[MapRequestPayload] LogBatchRequest $requestDto
    ): JsonResponse
    {
        return new JsonResponse(($this->ingestService)($requestDto), 202);
    }
}
