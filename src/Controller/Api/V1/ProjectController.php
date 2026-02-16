<?php

namespace App\Controller\Api\V1;

use App\Entity\User;
use App\Repository\Api\V1\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class ProjectController extends AbstractController
{
    public function __construct(
        private readonly ProjectRepository $projectRepository,
    ) {
    }

    #[Route('/api/v1/user/{user}/projects/', name: 'api_v1_get_user_projects', methods: ['GET'])]
    public function getUserProjects(User $user): JsonResponse
    {
        $projects = $this->projectRepository->getUserProjects($user->getId());
        $formattedJsonResponse = [
            'data' => $projects,
        ];

        return $this->json($formattedJsonResponse);
    }
}