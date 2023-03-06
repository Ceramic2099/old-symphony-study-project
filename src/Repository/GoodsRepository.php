<?php

namespace App\Repository;

use App\Entity\Goods;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\Expr\GroupBy;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Goods>
 *
 * @method Goods|null find($id, $lockMode = null, $lockVersion = null)
 * @method Goods|null findOneBy(array $criteria, array $orderBy = null)
 * @method Goods[]    findAll()
 * @method Goods[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GoodsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Goods::class);
    }

    public function save(Goods $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Goods $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function eightTopGoods()
    {
        return $this->createQueryBuilder('goods')
            ->orderBy('goods.popular_index', 'DESC')
            ->setMaxResults(6)
            ->join('goods.catalog', 'catalogs')
            ->addSelect('catalogs')
            ->getQuery()
            ->getResult()
            ;
    }


    public function selectAllGoodsFromCategoryWithFilter($catalogId, $searchText, $price, $seller, $check, $option, $byPopular, $byPrice, $byFeedback, $byNewone)
    {
        $qb = $this->createQueryBuilder('goods');
        $qb
            ->join('goods.catalog', 'catalogs')
            ->addSelect('catalogs')
            ->join('goods.seller', 'seller')
            ->addSelect('seller')
            ->leftJoin('goods.Feedback', 'feedback')
            ->addSelect('feedback')
            ;

        if ($catalogId) {
        $qb
            ->andWhere('catalogs.id LIKE :catalogId')
            ->setParameter('catalogId', "$catalogId")
            ;
        }

        if (isset($byPopular)) {
            $qb
                ->orderBy('goods.popular_index', "$byPopular")
            ;
        }

        if (isset($byPrice)) {
            $qb
                ->orderBy('goods.disc_price', "$byPrice")
            ;
        }

        if (isset($byFeedback)) {
            $qb
                ->groupBy('feedback.goods')
                ->orderBy('count(feedback.goods)', "$byFeedback")
            ;
        }

        if (isset($byNewone)) {
            $qb
                ->orderBy('goods.new_index', "$byNewone")
            ;
        }


        if ($option) {
            $qb
                ->andWhere('goods.keyfeature LIKE :keyfeature')
                ->setParameter('keyfeature', "$option")
            ;
        }


        if ($check == 'on') {
            $qb
                ->andWhere('goods.activ = true')
            ;
        }

        if ($searchText) {
            $qb
                ->andWhere('goods.description LIKE :search OR goods.name LIKE :search')
                ->setParameter('search', "%$searchText%")
            ;
        }

        if ($price) {

            $prices = explode(';', $price);
            $priceMin = $prices[0];
            $priceMax = $prices[1];

            $qb
                ->andWhere('goods.disc_price BETWEEN :priceMin AND :priceMax')
                ->setParameter('priceMin', "$priceMin")
                ->setParameter('priceMax', "$priceMax")
            ;
        }

        if ($seller) {
            $qb
                ->andWhere('seller.name LIKE :seller')
                ->setParameter('seller', "$seller")
            ;
        }

        return $qb

            ;
    }


//    /**
//     * @return Goods[] Returns an array of Goods objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('g.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Goods
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
