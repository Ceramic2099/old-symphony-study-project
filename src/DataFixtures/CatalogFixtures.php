<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Catalog;

class CatalogFixtures extends BaseFixtures
{
    private static $catalogName = [
        'Accessories',
        'Bags',
        'Cameras',
        'Clothing',
        'Electronics',
        'Fashion',
        'Furniture',
        'Lightings',
        'Mobiles',
        'Trends',
        'More',
    ];

    public function loadData(ObjectManager $manager): void
    {

        $this->createMany(Catalog::class, 10, function (Catalog $catalog){
            $catalog
                ->setName($this->faker->randomElement(self::$catalogName))
                ->setImage('assets/img/icons/departments/' . rand(1,12) . '.svg')
                ->setSort(rand(1,1000))
                ;
            if (rand(1,10) > 4) {
                $catalog->setActiv(true);
            }  else {
                $catalog->setActiv(false);
            }
        });
    }
}
