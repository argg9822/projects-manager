<?php

namespace App\Factory;

use App\Entity\Project;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Project>
 */
final class ProjectFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Project::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    protected function defaults(): array|callable
    {
        return [
            'created_at' => \DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween('-1 year', 'now')),
            'priority' => self::faker()->randomElement(['Alta', 'Media', 'Baja']),
            'status' => self::faker()->randomElement(['En progreso', 'Completado', 'Pendiente']),
            'title' => self::faker()->sentence(),
            'estimated_time' => self::faker()->randomFloat(2, 1, 100),
            'description' => self::faker()->paragraph(),
            'startDate' => self::faker()->dateTimeBetween('-1 year', 'now'),
            'endDate' => self::faker()->dateTimeBetween('now', '+1 year'),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Project $project): void {})
        ;
    }
}
