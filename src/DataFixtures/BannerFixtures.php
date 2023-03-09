<?php

namespace App\DataFixtures;

use App\Entity\Banner;
use Doctrine\Persistence\ObjectManager;

class BannerFixtures extends BaseFixtures
{
    function loadData(ObjectManager $manager)
    {
        $this->createMany(Banner::class, 7, function (Banner $banner) {
            $banner
                ->setName($this->faker->domainName())
                ->setImage('assets/img/content/home/banner/' . rand(1,5) . '.webp')
                ->setDescription($this->faker->paragraph())
                ;

            if (rand(1,10) > 2) {
                $banner->setActiv(true);
            }  else {
                $banner->setActiv(false);
            }

        });

        $manager->flush();
    }
}
