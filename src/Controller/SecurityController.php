<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\CatalogRepository;
use App\Security\Exception\CustomException;
use App\Security\LoginAuthAuthenticator;
use Doctrine\Persistence\ManagerRegistry;
use Psr\Cache\CacheItemInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;
use Symfony\Component\Security\Http\Authenticator\FormLoginAuthenticator;
use Symfony\Contracts\Cache\CacheInterface;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils, CatalogRepository $catalogRepository, CacheInterface $cache): Response
    {
        // if ($this->getUser()) {
        //     return $this->redirectToRoute('target_path');
        // }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error, 'catalogCategory' => $catalog]);
    }

    #[Route(path: '/register', name: 'app_register')]
    public function register(
        CatalogRepository $catalogRepository,
        CacheInterface $cache,
        Request $request,
        UserPasswordHasherInterface $hasher,
        ManagerRegistry $doctrine,
        UserCheckerInterface $checker,
        LoginAuthAuthenticator $authenticator,
        UserAuthenticatorInterface $userAuthenticator
    )
    {
        $catalog = $cache->get('catalog_data', function (CacheItemInterface $cacheItem) use ($catalogRepository) {
            $cacheItem->expiresAfter(intval($_ENV["CATALOG_CACHE_TIME"]));
            return $catalogRepository->findActivCategory();
        });

        if ($request->isMethod('POST')) {
            $user = new User();
            $user
                ->setEmail($request->request->get('mail'))
                ->setFullName($request->request->get('fullName'))
                ;
            if ($request->request->get('password') === $request->request->get('passwordReply')) {
                $user->setPassword($hasher->hashPassword($user, $request->request->get('password')));
            } else {
                $error = new CustomException();
                return $this->render('security/register.html.twig', ['catalogCategory' => $catalog, 'error' => $error]);

            }

            $em = $doctrine->getManager();
            $em->persist($user);
            $em->flush();

            $checker->checkPreAuth($user);
            return $userAuthenticator->authenticateUser($user, $authenticator, $request);

        }

        return $this->render('security/register.html.twig', ['catalogCategory' => $catalog, 'error' => '']);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
