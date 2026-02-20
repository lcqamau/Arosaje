<?php

namespace App\Events;

use App\Entity\User;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use Symfony\Component\Security\Core\User\UserInterface;

class JwtCreatedSubscriber
{
    public function updateJwtData(JWTCreatedEvent $event)
    {
        $user = $event->getUser();


        $userData = [
            'role' => $user->getRoles(),
            'email' => $user->getUserIdentifier(),
        ];

        $event->setData($userData);
    }
}