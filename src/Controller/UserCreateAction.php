<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Component\User\UserFactory;
use App\Component\User\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserCreateAction extends AbstractController
{
    public function __construct(
        private UserFactory $userFactory,
        private UserManager $userManager,
        private UserPasswordHasherInterface $passwordHasher,
    )
    {
    }
    public function __invoke(User $user): User{
        $user = $this->userFactory->create(
            $user->getEmail(),
            $user->getPassword(),
            $user->getFullName(),
            $user->getSurname(),
            $user->getAge()
        );
        $hashedPassword = $this->passwordHasher->hashPassword($user , $user->getPassword());
        $user->setPassword($hashedPassword);
        $this->userManager->save($user);
        return $user;
    }

}
