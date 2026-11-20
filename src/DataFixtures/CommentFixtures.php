<?php

namespace App\DataFixtures;

use App\Entity\Comment;
use App\Entity\Course;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class CommentFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $users = $manager->getRepository(User::class)->findAll();
        $courses = $manager->getRepository(Course::class)->findAll();
        $texts = [
            'Super cours, j’ai tout compris !',
            'Très clair et amusant.',
            'Un peu difficile à la fin, mais j’ai aimé.',
            'Mon enfant adore, merci !',
        ];

        foreach ($courses as $course) {
            // 2 utilisateurs différents par cours
            foreach (array_rand($users, 2) as $key) {
                $comment = new Comment();
                $comment->setUser($users[$key]);
                $comment->setCourse($course);
                $comment->setRating(rand(3, 5));
                $comment->setContent($texts[array_rand($texts)]);
                $comment->setIsActive(true);
                $manager->persist($comment);
            }
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class, CourseFixtures::class];
    }
}