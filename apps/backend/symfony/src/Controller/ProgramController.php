<?php

namespace App\Controller;

use App\Entity\Program;
use App\Repository\CategoryRepository;
use App\Repository\ProgramRepository;
use App\Service\ProgramService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/programs')]
final class ProgramController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(ProgramRepository $repo): JsonResponse
    {
        $programs = $repo->findAll();

        $data = array_map(fn($p) => [
            'id' => $p->getId(),
            'title' => $p->getTitle(),
            'synopsis' => $p->getSynopsis(),
            'poster' => $p->getPoster(),
            'category' => [
                'id' => $p->getCategory()->getId(),
                'name' => $p->getCategory()->getName(),
            ]
        ], $programs);

        return $this->json($data);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, CategoryRepository $catRepo, ProgramService $service): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['title']) || empty($data['synopsis']) || empty($data['category_id'])) {
            return $this->json(['error' => 'Missing data'], 400);
        }

        $category = $catRepo->find($data['category_id']);
        if (!$category) return $this->json(['error' => 'Category not found'], 404);

        $program = $service->create($data['title'], $data['synopsis'], $category, $data['poster'] ?? null);

        return $this->json([
            'id' => $program->getId(),
            'title' => $program->getTitle()
        ], 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(Request $request, CategoryRepository $catRepo, ProgramService $service, Program $program): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!empty($data['category_id'])) {
            $category = $catRepo->find($data['category_id']);
            if (!$category) return $this->json(['error' => 'Category not found'], 404);
            $data['category'] = $category;
        }

        $program = $service->update($program, $data);

        return $this->json([
            'id' => $program->getId(),
            'title' => $program->getTitle()
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(ProgramService $service, Program $program): JsonResponse
    {
        $service->delete($program);
        return $this->json(null, 204);
    }
}
