<?php

namespace App\Controller;

use App\Entity\Catalog;
use App\Entity\Feedback;
use App\Entity\Goods;
use App\Entity\Seller;
use App\Form\FeedbackFormType;
use App\Repository\BannerRepository;
use App\Repository\CatalogRepository;
use App\Repository\FeedbackRepository;
use App\Repository\GoodsRepository;
use App\Repository\UserRepository;
use App\Security\Exception\CustomException;
use ContainerJP5BEbZ\getGoodsRepositoryService;
use Doctrine\Common\Annotations\Annotation;
use Doctrine\ORM\EntityManager;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\PaginatorInterface;
use Psr\Cache\CacheItemInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Variable;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Contracts\Cache\CacheInterface;

class PageController extends AbstractController
{
    #[Route('/', name: 'app_start_page')]
    public function index(CatalogRepository $catalogRepository, BannerRepository $bannerRepository ,CacheInterface $cache, GoodsRepository $goodsRepository): Response
    {

        $catalogCategory = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        $banner = $cache->get('banner_data', function (CacheItemInterface $cacheItem) use ($bannerRepository) {
            $cacheItem->expiresAfter(intval($_ENV["BANNER_CACHE_TIME"]));
            return $bannerRepository->threeRandomBanners();
        });

        $topGoods = $cache->get('top_goods_data', function (CacheItemInterface $cacheItem) use ($goodsRepository) {
            $cacheItem->expiresAfter(intval($_ENV["TOPGOODS_CACHE_TIME"]));
            return $goodsRepository->eightTopGoods();
        });

        return $this->render('page/index.html.twig', ['catalogCategory' => $catalogCategory, 'banner' => $banner, 'topGoods' => $topGoods]);
    }

    #[Route('/catalog/all', name: 'app_catalog_all')]
    public function catalogCategoryAll(CatalogRepository $catalogRepository, CacheInterface $cache, GoodsRepository $goodsRepository, Request $request, PaginatorInterface $paginator): Response
    {
        $catalogCategory = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        if (isset($request->request) || isset($request->query)) {
            $cache->delete('goods_data');
        }

        $pagination = $cache->get('goods_data', function (CacheItemInterface $cacheItem) use ($goodsRepository, $paginator, $request) {
            $cacheItem->expiresAfter(intval($_ENV["GOODS_CACHE_TIME"]));
            return $paginator->paginate(
                $goodsRepository->selectAllGoodsFromCategoryWithFilter(null,
                    $request->request->get('searchName'),
                    $request->request->get('price'),
                    $request->request->get('seller'),
                    $request->request->get('check'),
                    $request->request->get('options'),
                    $request->query->get('popular'),
                    $request->query->get('price'),
                    $request->query->get('feedback'),
                    $request->query->get('newone')),
                $request->query->getInt('page', 1),6
            );
        });


        return $this->render('page/catalog_all.html.twig', ['catalogCategory' => $catalogCategory, 'manyGoods' => $pagination]);

    }

    #[Route('/catalog/{id}', name: 'app_catalog')]
    public function catalogCategory(CatalogRepository $catalogRepository, CacheInterface $cache, GoodsRepository $goodsRepository, Request $request, Catalog $catalog, PaginatorInterface $paginator): Response
    {
        $catalogCategory = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        $catalogId = $catalog->getId();

        if (isset($request->request) || isset($request->query)) {
            $cache->delete('goods_data');
        }

        $pagination = $cache->get('goods_data', function (CacheItemInterface $cacheItem) use ($goodsRepository, $paginator, $request, $catalogId) {
            $cacheItem->expiresAfter(intval($_ENV["GOODS_CACHE_TIME"]));
            return $paginator->paginate(
                $goodsRepository->selectAllGoodsFromCategoryWithFilter($catalogId,
                    $request->request->get('searchName'),
                    $request->request->get('price'),
                    $request->request->get('seller'),
                    $request->request->get('check'),
                    $request->request->get('options'),
                    $request->query->get('popular'),
                    $request->query->get('price'),
                    $request->query->get('feedback'),
                    $request->query->get('newone')),
                $request->query->getInt('page', 1),6
            );
        });


        return $this->render('page/catalog.html.twig', ['catalogCategory' => $catalogCategory, 'manyGoods' => $pagination]);

    }

    #[Route('/catalog/goods/{id}', name: 'app_goods_detail')]
    public function goodsDetail(CatalogRepository $catalogRepository,CacheInterface $cache,Request $request, ManagerRegistry $doctrine, GoodsRepository $goodsRepository, FeedbackRepository $feedbackRepository, Goods $goods): Response
    {

        $catalogCategory = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        $feedback = $feedbackRepository->findBy(['goods' => $goods]);
        $good = $goodsRepository->find($request->attributes->get('id'));

        $form = $this->createForm(FeedbackFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /**
             * @var Feedback $feedback
             */
            $feedback = $form->getData();
            $feedback
                ->setUser($this->getUser())
                ->setGoods($goodsRepository->find($request->attributes->get('id')))
                ->setCreatedAt(new \DateTime())
                ;

            $em = $doctrine->getManager();
            $em->persist($feedback);
            $em->flush();

            $this->addFlash('flash_message', 'Отзыв добавлен');

            return $this->redirectToRoute('app_goods_detail', ['id' => $request->attributes->get('id')]);
        }

        return $this->render('page/goods_detail.html.twig', ['catalogCategory' => $catalogCategory, 'feedbackForm' => $form->createView(), 'feedbacks' => $feedback, 'good' => $good]);
    }

    #[Route('/sale', name: 'app_sale')]
    public function sale(CatalogRepository $catalogRepository, CacheInterface $cache): Response
    {
        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        return $this->render('page/sale.html.twig', ['catalogCategory' => $catalog]);
    }

    #[Route('/contacts', name: 'app_contacts')]
    public function contacts(CatalogRepository $catalogRepository, CacheInterface $cache): Response
    {
        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        return $this->render('page/contacts.html.twig', ['catalogCategory' => $catalog]);
    }

    #[Route('/compare', name: 'app_compares')]
    public function compare(CatalogRepository $catalogRepository, CacheInterface $cache): Response
    {
        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        return $this->render('page/compare.html.twig', ['catalogCategory' => $catalog]);
    }

    #[Route('/cart', name: 'app_cart')]
    public function cart(CatalogRepository $catalogRepository, CacheInterface $cache): Response
    {
        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        return $this->render('page/cart.html.twig', ['catalogCategory' => $catalog]);
    }

    #[Route('/about', name: 'app_about')]
    public function about(CatalogRepository $catalogRepository, CacheInterface $cache): Response
    {
        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        return $this->render('page/about.html.twig', ['catalogCategory' => $catalog]);
    }

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/profile/{id}', name: 'app_profile')]
    public function profile(CatalogRepository $catalogRepository, CacheInterface $cache, Request $request, UserRepository $userRepository, UserPasswordHasherInterface $hasher, ManagerRegistry $doctrine, SluggerInterface $slugger): Response
    {
        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        $error = '';

        if ($request->isMethod('POST')) {
            $user = $userRepository->find($request->attributes->get('id'));
            if ($request->request->get('mail')) {
                $user->setEmail($request->request->get('mail'));
            }
            if ($request->request->get('phone')) {
                $user->setPhone($request->request->get('phone'));
            }
            if ($request->request->get('name')) {
                $user->setFullName($request->request->get('name'));
            }
            if ($request->request->get('password') === $request->request->get('passwordReply')) {
                $user->setPassword($hasher->hashPassword($user, $request->request->get('password')));
            } else {
                $error = new CustomException();
                return $this->render('page/profile.html.twig', ['catalogCategory' => $catalog, 'error' => $error]);
            }
            if ($request->files->get('avatar')) {
                /**
                 * @var UploadedFile|null $image
                 */
                $image = $request->files->get('avatar');
                $fileName = $slugger
                    ->slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME))
                    ->append('-' . uniqid())
                    ->append('.' . $image->guessExtension())
                    ->toString()
                ;

                if ($image->getSize() > 2000000) {
                    $error = ['messageKey' => 'Размер изображение превышает 2MB'];
                    return $this->render('page/profile.html.twig', ['catalogCategory' => $catalog, 'error' => $error]);
                }

                $newFile = $image->move($this->getParameter('uploads_dir'), $fileName);
                $user->setAvatar('assets/img/avatar/' . $fileName);
            }


            $em = $doctrine->getManager();
            $em->persist($user);
            $em->flush();



            $error = ['messageKey' => 'Изменения успешно сохранены'];
        };


        return $this->render('page/profile.html.twig', ['catalogCategory' => $catalog, 'error' => $error]);
    }
}
