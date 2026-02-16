<?php

namespace App\DataFixtures;

use App\Factory\ProjectFactory;
use App\Factory\ProjectMemberFactory;
use App\Factory\ProjectTaskFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::createOne([
            'email' => 'prueba@mail.com',
            'roles' => ['ROLE_ADMIN'],
        ]);

        UserFactory::createMany(20);
        ProjectFactory::createMany(100);
        ProjectMemberFactory::createMany(200);
        ProjectTaskFactory::createMany(300);
    }
}
