<?php

namespace App\DataFixtures;

use App\Entity\Goods;
use App\Entity\Seller;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class SellerFixtures extends BaseFixtures implements DependentFixtureInterface
{
    public function loadData(ObjectManager $manager): void
    {
        $this->createMany(Seller::class, 5, function (Seller $seller){
           $seller
               ->setDescription($this->faker->paragraph())
               ->setPhone($this->faker->phoneNumber())
               ->setEmail($this->faker->email())
               ->setName($this->faker->firstName())
               ->setAdres($this->faker->address())

               ->setImg('assets/img/avatar/' . rand(1,9) . '.jpg')
               ;
           for ($i = 0 ; $i <= 50 ; $i++ ) {
               $seller
                   ->addGood($this->getRandomReference(Goods::class));

           }
        });
        // $product = new Product();
        // $manager->persist($product);

        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            GoodsFixtures::class
        ];
    }

}
