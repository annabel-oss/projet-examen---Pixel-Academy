<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Level;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\SluggerInterface;

class CourseFixtures extends Fixture implements DependentFixtureInterface
{
    // 1. On reçoit le slugger (comme dans CategoryFixtures)
    public function __construct(private readonly SluggerInterface $slugger)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // 2. Le tableau de données : un petit tableau par cours
        $courses = [
            [
                'title' => 'Mon premier jeu avec Scratch',
                'shortDescription' => 'Fais bouger un personnage et ramasse des pièces.',
                'description' => 'Dans ce cours, tu découvres Scratch pas à pas. Tu dessines ton héros, tu le fais avancer avec le clavier, puis tu ajoutes des pièces à ramasser et un score.',
                'price' => '29.90',
                'duration' => '6 h',
                'category' => 0,
                'level' => 0,
                'daysAgo' => 2,
            ],
            [
                'title' =>'Jeu de plateforme',
                'shortDescription' => 'Saute, évite les pièges et crée tes propres niveaux.',
                'description'=>'Tu construis un jeu où ton héros saute de plateforme en plateforme. Tu apprends à gérer la gravité, les ennemis et les pièges, puis tu dessines tes propres niveaux. Un cours idéal pour passer au niveau supérieur après Scratch.',
                'price' => '39.90',
                'duration' => '8 h',
                'category' => 1,
                'level' => 1,
                'daysAgo' => 5,

            ],
            [
                'title' =>'Pixel art et animation',
                'shortDescription' => 'Dessine tes héros et fais-les marcher à l’écran.',
                'description'=>'Tu apprends à dessiner des personnages case par case, à choisir une palette de couleurs, puis à créer une animation de marche. À la fin, tu sais préparer des images prêtes à être utilisées dans tes jeux.',
                'price' => '34.90',
                'duration' => '10 h',
                'category' => 2,
                'level' => 0,
                'daysAgo' => 9,

            ],
            [
                'title' =>'Mon monde en 3D',
                'shortDescription' => 'Construis une île à explorer avec ton propre héros.',
                'description'=>"L'enfant pourra libérer toute sa créativité dans ce cours!Comment passer de la 2D sur papier à la 3D sur un écran?.nous verrons ensemble toute les étapes pour réaliser un décor",
                'price' => '32.50',
                'duration' => '7 h',
                'category' => 2,
                'level' => 1,
                'daysAgo' => 3,

            ],

            [
                'title' => 'Découverte de Minecraft : Construire mon premier monde',
                'shortDescription' => 'Apprends les bases de Minecraft et crée ton premier village en toute sécurité.',
                'description' => 'Dans ce cours, les enfants découvrent l’interface de Minecraft, apprennent à survivre les premières nuits, à récolter des ressources et à construire un petit village. On aborde aussi les règles de sécurité en ligne et le respect des autres joueurs.',
                'price' => '36.90',
                'duration' => '10 h',
                'category' => 3,
                'level' => 0,
                'daysAgo' => 7,
            ],
            [
                'title' => 'Roblox Studio : Créer mon premier jeu simple',
                'shortDescription' => 'Initiation à Roblox Studio pour créer un petit parcours d’obstacles.',
                'description' => 'Les élèves apprennent à utiliser Roblox Studio, à placer des objets, à créer un simple parcours d’obstacles et à tester leur jeu. Introduction progressive au langage Lua avec des blocs visuels et du code très simple.',
                'price' => '38.90',
                'duration' => '5 h',
                'category' => 4,
                'level' => 1,
                'daysAgo' => 8,
            ],
            [
                'title' => 'Game Design : Inventer mon propre jeu de plateforme',
                'shortDescription' => 'Apprends les bases du game design en inventant un jeu de plateforme papier puis digital.',
                'description' => 'Les enfants imaginent un personnage, des niveaux, des obstacles et un système de points. On passe ensuite à un outil simple (Scratch ou Construct) pour transformer leur idée en petit jeu jouable.',
                'price' => '36.90',
                'duration' => '10 h',
                'category' => 1,
                'level' => 1,
                'daysAgo' => 9,
            ],
            [
                'title' => 'Scratch : Programmer mon premier jeu de course',
                'shortDescription' => 'Crée un jeu de course coloré avec Scratch sans aucune connaissance préalable.',
                'description' => 'Pas à pas, les enfants apprennent les blocs Scratch, les boucles, les conditions et les variables pour créer un jeu de course avec plusieurs personnages et un système de score.',
                'price' => '36.90',
                'duration' => '5 h',
                'category' => 0,
                'level' => 1,
                'daysAgo' => 3,
            ],
            [
                'title' => 'Esport pour débutants : Jouer en équipe et bien communiquer',
                'shortDescription' => 'Découvre l’esprit d’équipe et les bonnes pratiques de communication en jeu.',
                'description' => 'Ce cours aborde le fair-play, la communication positive, la gestion de la frustration et le travail d’équipe à travers des jeux multi-joueurs adaptés (Rocket League, Among Us, Fall Guys…). Aucune compétition intensive.',
                'price' => '36.90',
                'duration' => '10 h',
                'category' => 4,
                'level' => 1,
                'daysAgo' => 8,
            ],
            [
                'title' => 'Créer des skins et des personnages 3D simples',
                'shortDescription' => 'Apprends à dessiner et personnaliser des personnages pour Minecraft et Roblox.',
                'description' => 'Les enfants découvrent les bases du pixel art et de la modélisation simple. Ils créent leur propre skin Minecraft et un avatar Roblox original en respectant les règles de propriété intellectuelle.',
                'price' => '36.90',
                'duration' => '6 h',
                'category' => 2,
                'level' => 1,
                'daysAgo' => 1,
            ],
            [
                'title' => 'Introduction à Unity pour les jeunes : Mon premier jeu 2D',
                'shortDescription' => 'Découvre Unity et crée un petit jeu de plateforme 2D très simple.',
                'description' => 'Approche progressive d’Unity destinée aux 12-14 ans. On apprend à déplacer un personnage, à créer des plateformes, à ajouter des collisions et un système de score. Code C# très guidé et commenté.',
                'price' => '36.90',
                'duration' => '10 h',
                'category' => 4,
                'level' => 2,
                'daysAgo' => 12,
            ],
            [
                'title' => 'Sécurité et bien-être en ligne dans le gaming',
                'shortDescription' => 'Apprends à jouer en toute sécurité et à protéger son identité en ligne.',
                'description' => 'Cours essentiel qui traite du cyberharcèlement, des mots de passe, de la protection des données personnelles, de la gestion du temps d’écran et de l’équilibre entre jeu et vie réelle. Approche positive et interactive.',
                'price' => '36.90',
                'duration' => '10 h',
                'category' => 0,
                'level' => 1,
                'daysAgo' => 7,
            ],


        ];

        // 3. La boucle : on traite chaque cours du tableau
        foreach ($courses as $data) {

            // a) On crée l'objet vide
            $course = new Course();

            // b) On remplit ses champs avec les setters
            $course->setTitle($data['title']);
            $course->setSlug($this->slugger->slug($data['title'])->lower()->toString());
            $course->setShortDescription($data['shortDescription']);
            $course->setDescription($data['description']);
            $course->setPrice($data['price']);
            $course->setDuration($data['duration']);
            $course->setIsPublished(true);

            // La date : aujourd'hui, reculée de X jours
            $date = new \DateTimeImmutable();
            $course->setCreatedAt($date->modify('-' . $data['daysAgo'] . ' days'));

            // On retrouve la catégorie et le niveau créés par les autres fixtures
            $course->setCategory($this->getReference('category_' . $data['category'], Category::class));
            $course->setLevel($this->getReference('level_' . $data['level'], Level::class));

            // c) On prépare l'enregistrement
            $manager->persist($course);
        }

        // 4. On envoie tout en base, UNE SEULE FOIS, après la boucle
        $manager->flush();
    }

    // 5. Dit à Symfony : "charge d'abord les catégories et les niveaux"
    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
            LevelFixtures::class,
        ];
    }
}
