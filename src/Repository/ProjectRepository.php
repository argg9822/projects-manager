<?php

namespace App\Repository;

use App\Entity\Project;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

/**
 * @extends ServiceEntityRepository<Project>
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    public function getProjectsByUser($currentUserId)
    {
        return $this->createQueryBuilder('project')
            ->innerJoin('project.projectMembers', 'projectMembers')
            ->andWhere('projectMembers.members = :id')
            ->setParameter('id', $currentUserId)
            ->addSelect('projectMembers')
            ->orderBy('project.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getAllProjects()
    {
        return $this->createQueryBuilder('project')
            ->innerJoin('project.projectMembers', 'projectMembers')
            ->addSelect('projectMembers')
            ->orderBy('project.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return Project[] Returns an array of Project objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Project
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
