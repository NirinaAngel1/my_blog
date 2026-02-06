<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\User;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setEmail('admin@email.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $password = $this->hasher->hashPassword($admin,'mdpadmin');
        $admin->setPassword($password);
        $manager->persist($admin);

        $user1 = new User();
        $user1->setEmail('user1@email.com');
        $user1->setUsername('Descartes');
        $user1->setRoles(['ROLE_USER']);

        $password_user1 = $this->hasher->hashPassword($user1, 'mdpuser1');

        $user1->setPassword($password_user1);

        $manager->persist($user1);

        $manager->flush();
    }
}
