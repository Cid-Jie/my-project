<?php

namespace App\Service;

use App\Entity\Program;
use App\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;

class ProgramService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function create(string $title, string $synopsis, Category $category, ?string $poster = null): Program
    {
        $program = new Program();
        $program->setTitle($title);
        $program->setSynopsis($synopsis);
        $program->setPoster($poster);
        $program->setCategory($category);

        $this->em->persist($program);
        $this->em->flush();

        return $program;
    }

    public function update(Program $program, array $data): Program
    {
        $program->setTitle($data['title'] ?? $program->getTitle());
        $program->setSynopsis($data['synopsis'] ?? $program->getSynopsis());
        $program->setPoster($data['poster'] ?? $program->getPoster());

        if (!empty($data['category']) && $data['category'] instanceof Category) {
            $program->setCategory($data['category']);
        }

        $this->em->flush();

        return $program;
    }

    public function delete(Program $program): void
    {
        $this->em->remove($program);
        $this->em->flush();
    }
}
