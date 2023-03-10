<?php

namespace App\DataFixtures;

use App\Entity\Catalog;
use App\Entity\Feedback;
use App\Entity\Goods;
use App\Entity\Seller;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class GoodsFixtures extends BaseFixtures implements DependentFixtureInterface
{
    public function loadData(ObjectManager $manager): void
    {
        $this->createMany(Goods::class, 150, function (Goods $goods){

            $goods
                ->setDescription($this->faker->paragraph(1))
                ->setImg('assets/img/content/home/goods/' . rand(1,15) . '.webp')
                ->setName($this->faker->name())
                ->setCount(rand(1,10))
                ->setPrice(rand(500,1000))
                ->setDiscPrice(rand(10,499))

                ->setCatalog($this->getRandomReference(Catalog::class))
                ->setKeyfeature($this->faker->city())
                ->setNewIndex($this->faker->numberBetween(1,1000))
                ->setPopularIndex($this->faker->numberBetween(1,1000))
                ;
            if (rand(1,10) > 3) {
                $goods->setActiv(true);
            }  else {
                $goods->setActiv(false);
            }



        });

        // $product = new Product();
        // $manager->persist($product);

        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            CatalogFixtures::class,
        ];
    }
}
