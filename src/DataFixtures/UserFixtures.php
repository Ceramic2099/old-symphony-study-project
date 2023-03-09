<?php

namespace App\DataFixtures;

use App\Entity\Feedback;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends BaseFixtures
{
    private $userPasswordHasher;

    public function __construct(UserPasswordHasherInterface $userPasswordHasher)
    {
        $this->userPasswordHasher = $userPasswordHasher;
    }
    public function loadData(ObjectManager $manager): void
    {
        $this->createMany(User::class, 5, function (User $user) {
            $user
                ->setEmail($this->faker->email())
                ->setFullName($this->faker->name())
                ->setAvatar('assets/img/avatar/' . rand(1,9) . '.jpg')
                ->setPhone($this->faker->phoneNumber())
                ->setPassword($this->userPasswordHasher->hashPassword($user, 123456))
                ;
        });

        $manager->flush();
    }


}
