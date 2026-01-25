<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Service\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
final class CategoryController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(CategoryRepository $repo): JsonResponse
    {
        $categories = $repo->findAll();

        $data = array_map(fn($cat) => [
            'id' => $cat->getId(),
            'name' => $cat->getName()
        ], $categories);

        return $this->json($data);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, CategoryService $service): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['name'])) {
            return $this->json(['error' => 'Name is required'], 400);
        }

        $category = $service->create($data['name']);

        return $this->json([
            'id' => $category->getId(),
            'name' => $category->getName()
        ], 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(Request $request, CategoryService $service, Category $category): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $category = $service->update($category, $data['name'] ?? $category->getName());

        return $this->json([
            'id' => $category->getId(),
            'name' => $category->getName()
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(CategoryService $service, Category $category): JsonResponse
    {
        $service->delete($category);

        return $this->json(null, 204);
    }
}
