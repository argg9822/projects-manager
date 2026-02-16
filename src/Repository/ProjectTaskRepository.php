<?php

namespace App\Repository;

use App\Entity\ProjectTask;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

/**
 * @extends ServiceEntityRepository<ProjectTask>
 */
class ProjectTaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProjectTask::class);
    }

    /**
     * Tareas con estado Pendiente
     */

    public function findPendingTasks($currentUserId)
    {
        return $this->createQueryBuilder('project_task')
            ->andWhere('project_task.status = :status')
            ->andWhere('project_task.assigned_to = :id')
            ->setParameter('status', 'Pendiente')
            ->setParameter('id', $currentUserId)
            ->setMaxResults(5)
            ->orderBy('project_task.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getProjectTasks($id)
    {
        return $this->createQueryBuilder('project_task')
            ->andWhere('project_task.project = :id')
            ->setParameter('id', $id)
            ->orderBy('project_task.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getAllTasks()
    {
        return $this->createQueryBuilder('project_task')
            ->orderBy('project_task.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return ProjectTask[] Returns an array of ProjectTask objects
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

    //    public function findOneBySomeField($value): ?ProjectTask
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
