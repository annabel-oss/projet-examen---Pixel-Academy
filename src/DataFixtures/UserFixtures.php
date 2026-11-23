<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $users = [

                ['admin@pixel.be', 'Admin', 'Pixel', ['ROLE_ADMIN']],
                ['lea@pixel.be', 'Léa', 'Martin', ['ROLE_USER']],
                ['tom@pixel.be', 'Tom', 'Dubois', ['ROLE_USER']],
                ['emma@pixel.be', 'Emma','Lambert', ['ROLE_USER']],
                ['noah@pixel.be', 'Noah','Peeters', ['ROLE_USER']],
                ['lucas@pixel.be', 'Lucas','Bernard', ['ROLE_USER']],
                ['sophie@pixel.be', 'Sophie','Moreau', ['ROLE_USER']],
                ['hugo@pixel.be', 'Hugo', 'Laurent', ['ROLE_USER']],
                ['julie@pixel.be', 'Julie', 'Simon', ['ROLE_USER']],
                ['Nathan@pixel.be', 'Nathan', 'Petit', ['ROLE_USER']],
                ['clara@pixel.be', 'Clara', 'Robert', ['ROLE_USER']],
                ['maxime@pixel.be', 'Maxime', 'Richard', ['ROLE_USER']],
                ['chloe@pixel.be', 'Chloé', 'Durand', ['ROLE_USER']],
                ['antoine@pixel.be', 'Antoine', 'Leroy',['ROLE_USER']],
                ['manon@pixel.be', 'Manon', 'Roux', ['ROLE_USER']],



        ];

        foreach ($users as $i => [$email, $firstName, $lastName, $roles]) {
            $user = new User();
            $user->setEmail($email);
            $user->setFirstName($firstName);
            $user->setLastName($lastName);
            $user->setRoles($roles);
            $user->setPassword($this->hasher->hashPassword($user, 'password'));
            $user->setImage(null);
            $user->setIsDisabled(false);
            $user->setCreatedAt(new \DateTimeImmutable('-' . (30 - $i) . ' days'));

            $manager->persist($user);
            $this->addReference('user_' . $i, $user);
        }

        $manager->flush();
    }
}
