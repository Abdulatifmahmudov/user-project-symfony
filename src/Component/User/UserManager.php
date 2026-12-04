<?php

declare(strict_types=1);

use Doctrine\ORM\EntityManagerInterface;
use App\Component\User;

class UserManager
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }
    public function save(\App\Entity\User $user): void
    {
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }
}
