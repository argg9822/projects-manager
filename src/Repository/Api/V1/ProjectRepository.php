<?php

namespace App\Repository\Api\V1;

use App\Entity\Project;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    public function getUserProjects($userId)
    {        
        $query = $this->createQueryBuilder('p')
            ->select('p.id, p.title, p.description')
            ->innerJoin('p.projectMembers', 'pm')
            ->where('pm.members = :userId')
            ->setParameter('userId', $userId)
            ->getQuery();

        return $query->getArrayResult();
    }
}
