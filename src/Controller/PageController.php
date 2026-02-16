<?php 

namespace App\Controller;

use App\Entity\Project;
use App\Entity\User;
use App\Repository\ProjectRepository;
use App\Repository\ProjectTaskRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class PageController extends AbstractController
{

    public function __construct(
        private ProjectTaskRepository $projectTaskRepository,
        private UserRepository $userRepository
    ) {}

    #[Route('/projects', name: 'app_home')]
    // #[Route('/projects', name: 'projects')]
    public function home(ProjectRepository $projectRepository, #[CurrentUser] ?User $user) : Response
    {
        if(!$user) {
            return $this->redirectToRoute('app_login');
        }

        $filter = $_GET['filter'] ?? 'all';
        if ($filter === 'mine') {
            $projects = $projectRepository->getProjectsByUser($user->getId());
        } else {
            $projects = $projectRepository->getAllProjects();
        }

        $tasks = $this->projectTaskRepository->findPendingTasks($user->getId());

        return $this->render('pages/home.html.twig', [
            'title' => 'Proyectos',
            'projects' => $projects,
            'tasks' => $tasks
        ]);
    }

    #[Route('/projects/new', name: 'project_new')]
    public function projectNew(#[CurrentUser] ?User $user) : Response
    {
        $tasks = $this->projectTaskRepository->findPendingTasks($user->getId());

        return $this->render('project/new.html.twig', [
            'title' => 'Nuevo proyecto',
            'project' => null,
            'tasks' => $tasks
        ]);
    }

    #[Route('/projects/edit/{id}', name: 'project_edit')]
    public function projectEdit(Project $project, #[CurrentUser] ?User $user) : Response
    {
        $tasks = $this->projectTaskRepository->findPendingTasks($user->getId());
        // Obtener el projectMember del user actual para el proyecto
        $projectMember = $project->getProjectMembers()->filter(function($member) use ($user) {
            return $member->getMembers()->getId() === $user->getId();
        })->first();

        return $this->render('project/edit.html.twig', [
            'project' => $project,
            'tasks' => $tasks,
            'projectMember' => $projectMember
        ]);
    }

    #[Route('/project/{id}/tasks', name: 'app_project_tasks')]
    public function projectTaskList(Project $project, #[CurrentUser] ?User $user): Response
    {
        $tasksList = $project->getProjectTasks($project->getId());
        $tasks = $this->projectTaskRepository->findPendingTasks($user->getId());

        return $this->render('project_tasks/list.html.twig', [            
            'project_title' => $project->getTitle(),
            'project_id' => $project->getId(),
            'tasksList' => $tasksList,
            'tasks' => $tasks
        ]);
    }

    #[Route('/project/{id}/tasks/new', name: 'app_project_tasks_new')]
    public function ProjectTasksNew(Project $project, #[CurrentUser] ?User $user): Response
    {
        $users = $this->userRepository->getAllUsers();
        $tasks = $this->projectTaskRepository->findPendingTasks($user->getId());

        return $this->render('project_tasks/new.html.twig', [
            'project_title' => $project->getTitle(),
            'project_id' => $project->getId(),
            'users' => $users,
            'tasks' => $tasks,
        ]);
    }
}