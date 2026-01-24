<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class PingController extends AbstractController
{
    #[Route('/ping', name: 'api_ping', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json([
            'status' => 'ok',
            'message' => 'API is up and running',
            'timestamp' => (new \DateTime())->format('c'),
        ]);
    }
}
