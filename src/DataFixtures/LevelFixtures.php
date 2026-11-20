<?php

namespace App\DataFixtures;

use App\Entity\Level;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LevelFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $levels = [
            ['Débutant', 'Aucune connaissance n\'est nécessaire.'],
            ['Intermédiaire', 'Avoir terminé un cours débutant ou savoir déplacer un personnage dans Scratch.'],
            ['Avancé', 'Avoir déjà créé au moins un jeu complet.'],
        ];

        foreach ($levels as $i => [$name, $prerequisite]) {
            $level = new Level();
            $level->setName($name);
            $level->setPrerequisite($prerequisite);
            $manager->persist($level);

            $this->addReference('level_' . $i, $level);
        }

        $manager->flush();
    }
}
