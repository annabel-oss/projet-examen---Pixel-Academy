<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\SluggerInterface;

class CategoryFixtures extends Fixture
{
    public function __construct(private readonly SluggerInterface $slugger)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $names = ['Scratch', 'Plateforme', 'Pixel art', 'Jeux en 3D', 'Programmation'];

        foreach ($names as $i => $name) {
            $category = new Category();
            $category->setName($name);
            $category->setSlug($this->slugger->slug($name)->lower()->toString());
            $category->setImage(null);
            $manager->persist($category);

            // On garde la catégorie en mémoire pour les fixtures des cours
            $this->addReference('category_' . $i, $category);
        }

        $manager->flush();
    }
}
