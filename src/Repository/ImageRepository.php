<?php

namespace App\Repository;

use App\Entity\Image;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Image>
 *
 * @method Image|null find($id, $lockMode = null, $lockVersion = null)
 * @method Image|null findOneBy(array $criteria, array $orderBy = null)
 * @method Image[]    findAll()
 * @method Image[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ImageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Image::class);
    }

    /**
     * Récupère toutes les images triées par date de création décroissante
     *
     * @return Image[] Returns an array of Image objects
     */
    public function findAllOrderedByDate(): array
    {
        return $this->createQueryBuilder('i')
            ->orderBy('i.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les images récentes (limitées)
     *
     * @param int $limit Nombre maximum d'images à retourner
     * @return Image[] Returns an array of Image objects
     */
    public function findRecent(int $limit = 10): array
    {
        return $this->createQueryBuilder('i')
            ->orderBy('i.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche des images par texte
     *
     * @param string $searchTerm Terme de recherche
     * @return Image[] Returns an array of Image objects
     */
    public function searchByText(string $searchTerm): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.imageText LIKE :term')
            ->setParameter('term', '%' . $searchTerm . '%')
            ->orderBy('i.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
