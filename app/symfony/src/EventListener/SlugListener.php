<?php

namespace App\EventListener;

use App\Attribute\SlugSource;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Persistence\ObjectRepository;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsDoctrineListener(event: Events::prePersist)]
#[AsDoctrineListener(event: Events::preUpdate)]
final class SlugListener
{
    public function __construct(
        private readonly SluggerInterface $slugger,
        private readonly EntityManagerInterface $em,
    ) {
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $this->handleSlug($args->getObject());
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $this->handleSlug($args->getObject());
    }

    private function handleSlug(object $entity): void
    {
        if (!property_exists($entity, 'slug') || !method_exists($entity, 'setSlug')) {
            return;
        }

        $reflection = new \ReflectionClass($entity);
        $attributes = $reflection->getAttributes(SlugSource::class);
        $sourceField = $attributes[0]->newInstance()->field ?? 'title';

        $getter = 'get'.ucfirst($sourceField);
        if (!method_exists($entity, $getter)) {
            return;
        }

        $slugBase = $this->slugger->slug($entity->$getter())->lower()->toString();
        $slug = $slugBase;
        $i = 1;

        $repo = $this->em->getRepository($entity::class);

        while ($this->slugExists($repo, $slug, $entity)) {
            $slug = $slugBase.'-'.$i++;
        }

        $entity->setSlug($slug);
    }

    /**
     * @template T of object
     *
     * @param ObjectRepository<T> $repository
     */
    private function slugExists(ObjectRepository $repository, string $slug, object $entity): bool
    {
        $existing = $repository->findOneBy(['slug' => $slug]);
        if (!$existing) {
            return false;
        }

        return $existing !== $entity;
    }
}
