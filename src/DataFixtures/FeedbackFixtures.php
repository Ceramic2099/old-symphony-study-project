<?php

namespace App\DataFixtures;

use App\Entity\Feedback;
use App\Entity\Goods;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class FeedbackFixtures extends BaseFixtures implements DependentFixtureInterface
{
    public function loadData(ObjectManager $manager): void
    {
        $this->createMany(Feedback::class, 300, function (Feedback $feedback) {
           $feedback
               ->setText($this->faker->paragraph())
               ->setUser($this->getRandomReference(User::class))
               ->setGoods($this->getRandomReference(Goods::class))
               ->setCreatedAt($this->faker->dateTimeBetween('-50 days', '-1 day'))
           ;
        });

        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            UserFixtures::class,
            GoodsFixtures::class
        ];
    }
}
