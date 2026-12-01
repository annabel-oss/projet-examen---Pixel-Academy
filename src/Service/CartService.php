<?php

namespace App\Service;

use App\Entity\Course;
use App\Repository\CourseRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly CourseRepository $courseRepository,
    ) {
    }

    /** La liste des id enregistrée dans la session */
    private function getIds(): array
    {
        return $this->requestStack->getSession()->get('cart', []);
    }

    public function add(int $id): void
    {
        $ids = $this->getIds();

        if (!in_array($id, $ids, true)) {      // pas de doublon
            $ids[] = $id;
        }

        $this->requestStack->getSession()->set('cart', $ids);
    }

    public function remove(int $id): void
    {
        $ids = array_values(array_diff($this->getIds(), [$id]));
        $this->requestStack->getSession()->set('cart', $ids);
    }

    public function clear(): void
    {
        $this->requestStack->getSession()->remove('cart');
    }

    public function has(int $id): bool
    {
        return in_array($id, $this->getIds(), true);
    }

    public function count(): int
    {
        return count($this->getIds());
    }

    /** @return Course[] les formations du panier (uniquement celles qui sont publiées) */
    public function getCourses(): array
    {
        $ids = $this->getIds();

        if ($ids === []) {
            return [];
        }

        return $this->courseRepository->findBy(['id' => $ids, 'isPublished' => true]);
    }

    public function getTotal(): float
    {
        $total = 0.0;

        foreach ($this->getCourses() as $course) {
            $total += (float) $course->getPrice();
        }

        return $total;
    }
}
