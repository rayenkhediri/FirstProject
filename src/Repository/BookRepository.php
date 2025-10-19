<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * Get total number of books using DQL
     *
     * @return int
     */
    public function getNbrBooksDql(): int
    {
        $em = $this->getEntityManager();
        $dql = 'SELECT COUNT(b.id) FROM App\\Entity\\Book b';
        $query = $em->createQuery($dql);

        return (int) $query->getSingleScalarResult();
    }

    /**
     * Get total number of books using QueryBuilder
     *
     * @return int
     */
    public function getNbrBooksQueryBuilder(): int
    {
        $qb = $this->createQueryBuilder('b')
            ->select('COUNT(b.id)');

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * Get books by author using DQL
     *
     * @param mixed $authorId Author id or Author entity
     * @return Book[]
     */
    public function getBooksByAuthorDql($authorId): array
    {
        $em = $this->getEntityManager();
        $dql = 'SELECT b FROM App\\Entity\\Book b WHERE b.author = :author';
        $query = $em->createQuery($dql)
            ->setParameter('author', $authorId);

        return $query->getResult();
    }

    /**
     * Get books by author using QueryBuilder
     *
     * @param mixed $authorId Author id or Author entity
     * @return Book[]
     */
    public function getBooksByAuthorQueryBuilder($authorId): array
    {
        $qb = $this->createQueryBuilder('b')
            ->andWhere('b.author = :author')
            ->setParameter('author', $authorId)
            ->orderBy('b.id', 'ASC');

        return $qb->getQuery()->getResult();
    }

//    /**
//     * @return Book[] Returns an array of Book objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Book
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
