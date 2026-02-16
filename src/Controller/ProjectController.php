<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\ProjectMember;
use App\Entity\User;
use App\Repository\ProjectTaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class ProjectController extends AbstractController
{
    #[Route('/project/new', name: 'app_project_create', methods: ['POST', 'GET'])]
    public function projectCreate(
        #[CurrentUser()] ?User $user,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator,
        Request $request,
        ProjectTaskRepository $projectTaskRepository
    ): Response
    {
        $data = $request->request;
        $projectErrors = [];
        $membersErrors = [];

        if($request->isMethod('POST')) {
            $project = (new Project())
                ->setTitle($data->get('title'))
                ->setDescription($data->get('description'))
                ->setStatus($data->get('status'))
                ->setPriority($data->get('priority'))
                ->setStartDate(new \DateTime($data->get('startDate')))
                ->setEndDate(new \DateTime($data->get('endDate')))
                ->setEstimatedTime($data->get('estimatedTime'))
                ->setCreatedAt(new \DateTimeImmutable());
                
            // Guardar miembros del proyecto
            $members = (new ProjectMember())
                ->setMembers($user)
                ->setProjects($project)
                ->setHourlyRate($data->get('hourlyRate'))
                ->setCreatedAt(new \DateTimeImmutable());

            $projectErrors = $validator->validate($project);
            $membersErrors = $validator->validate($members);

            if(!$projectErrors->count() && !$membersErrors->count()){
                $entityManager->persist($project);
                $entityManager->persist($members);
                $entityManager->flush();

                $this->addFlash('success', 'Proyecto creado correctamente.');

                return $this->redirectToRoute('project_edit', [
                    'id' => $project->getId()                    
                ]);
            }
        }

        $projectErrors = array_merge($projectErrors, $membersErrors);
        $tasks = $projectTaskRepository->findPendingTasks($user->getId());

        return $this->render('project/new.html.twig', [
            'errors' => $projectErrors ?? [],
            'data' => $data->all(),
            'tasks' => $tasks,
            'project' => null
        ]);
    }

    #[Route('/project/{project}/update', name: 'app_project_update')]
    public function projectUpdate(
        #[CurrentUser()] ?User $user,
        Project $project,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator,
        Request $request,
        ProjectTaskRepository $projectTaskRepository
    ): Response
    {
        $member = $project->getProjectMembers()->filter(function($member) use ($user) {
            return $member->getMembers()->getId() === $user->getId();
        })->first();

        $tasks = $projectTaskRepository->findPendingTasks($user->getId());

        if(!$member || $member->getMembers()->getId() != $user->getId()) {            
            $this->addFlash('error', 'No tienes permisos para editar este proyecto.');

            return $this->render('project/edit.html.twig', [
                'tasks' => $tasks,
                'project' => $project
            ]);
        }

        $errors = [];
        $data = $request->request;

        if($request->isMethod('POST')) {
            $project
                ->setTitle($data->get('title'))
                ->setDescription($data->get('description'))
                ->setStatus($data->get('status'))
                ->setPriority($data->get('priority'))
                ->setStartDate(new \DateTime($data->get('startDate')))
                ->setEndDate(new \DateTime($data->get('endDate')))
                ->setEstimatedTime($data->get('estimatedTime'))
                ->setUpdatedAt(new \DateTime());
                
            // Actualizar miembros del proyecto
            if ($member) {
                $member
                    ->setHourlyRate($data->get('hourlyRate'))
                    ->setUpdatedAt(new \DateTime());
            }

            $projectErrors = $validator->validate($project);
            $membersErrors = $validator->validate($member);

            if(!$projectErrors->count() && !$membersErrors->count()){
                $entityManager->persist($project);
                if ($member) {
                    $entityManager->persist($member);
                }
                $entityManager->flush();

                $this->addFlash('success', 'Proyecto actualizado correctamente.');

                return $this->redirectToRoute('project_edit', [
                    'id' => $project->getId()                    
                ]);
            }

            foreach ($projectErrors as $error) {
                $errors[] = $error->getMessage();
            }

            foreach ($membersErrors as $error) {
                $errors[] = $error->getMessage();
            }
        }        

        return $this->render('project/edit.html.twig', [
            'errors' => $errors,
            'data' => $data->all(),
            'tasks' => $tasks,
            'project' => $project
        ]);
    }
}
