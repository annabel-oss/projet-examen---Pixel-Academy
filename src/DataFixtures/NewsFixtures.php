<?php

namespace App\DataFixtures;

use App\Entity\News;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\SluggerInterface;

class NewsFixtures extends Fixture
{
    public function __construct(private readonly SluggerInterface $slugger)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $news = [
            ['Bienvenue sur Pixel Academy', 'Notre école de jeux vidéo ouvre ses portes ! Découvre nos premiers cours et crée ton premier jeu dès aujourd’hui.', 1],
            ['Nouveau cours : Unity pour les jeunes', 'Un nouveau cours pour apprendre à créer un jeu de plateforme 2D avec Unity, pas à pas et avec du code très guidé.', 3],
            ['Atelier Minecraft pendant les vacances', 'Rejoins-nous pour construire un village en équipe. Places limitées, pense à réserver tes cours à l’avance.', 6],
            ['Conseils pour jouer en sécurité', 'Mots de passe, pseudo, discussions en ligne : voici nos règles d’or pour jouer sereinement avec tes amis.', 10],
            ['Les gagnants du concours de pixel art', 'Bravo à tous les participants ! Découvre les plus beaux personnages dessinés case par case par nos élèves.', 14],
            ['Du nouveau pour les cours de Scratch', 'Nous avons ajouté de nouveaux exercices pour t’entraîner avec les boucles, les variables et les scores.', 20],
        ];

        foreach ($news as [$name, $content, $daysAgo]) {
            $item = new News();
            $item->setName($name);
            $item->setSlug($this->slugger->slug($name)->lower()->toString());
            $item->setContent($content);
            $item->setImage(null);
            $item->setCreatedAt(new \DateTimeImmutable('-' . $daysAgo . ' days'));

            $manager->persist($item);
        }

        $manager->flush();
    }
}