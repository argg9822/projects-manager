<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\ProjectTask;
use App\Entity\User;
use App\Repository\ProjectTaskRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ProjectTasksController extends AbstractController
{
    public function __construct(
        
    ) {}

    #[Route('/project/{project}/tasks/create', name: 'app_project_tasks_create')]
    public function projectTaskCreate(
        #[CurrentUser()] ?User $user,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator,
        Request $request,
        Project $project,
        ProjectTaskRepository $projectTaskRepository,
        UserRepository $userRepository
    ): Response
    {
        $data = $request->request;
        $errors = [];

        if($request->isMethod('POST')) {
            // Nuevo objeto de user para assignedTo
            $assignedTo = $userRepository->getUserById($data->get('assigned_to'));

            $project_task = (new ProjectTask())
                ->setName($data->get('name'))
                ->setDescription($data->get('description'))
                ->setAssignedTo($assignedTo)
                ->setProject($project)
                ->setStatus('Pendiente')
                ->setCreatedAt(new \DateTimeImmutable());
                
            $errors = $validator->validate($project_task);
            
            if(!$errors->count() ){
                $entityManager->persist($project_task);
                $entityManager->flush();

                return $this->redirectToRoute('app_project_tasks', [
                    'id' => $project->getId(),
                ]);
            }
        }

        $tasks = $projectTaskRepository->findPendingTasks($user->getId());

        return $this->render('project_tasks/list.html.twig', [            
            'project_title' => $project->getTitle(),
            'project_id' => $project->getId(),
            'tasks' => $tasks
        ]);
    }
}
