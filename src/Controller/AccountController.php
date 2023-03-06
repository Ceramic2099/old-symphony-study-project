<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\CatalogRepository;
use Psr\Cache\CacheItemInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Cache\CacheInterface;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
/**
 * @method User|null getUser()
 */
class AccountController extends AbstractController
{
    #[Route('/account', name: 'app_account')]
    public function index(CatalogRepository $catalogRepository, CacheInterface $cache): Response
    {
        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        return $this->render('account/index.html.twig', ['catalogCategory' => $catalog]);
    }
}
