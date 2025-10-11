<?php

namespace App\Domain\Services;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Domain\ValueObjects\Email;
use Exception;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login(string $email, string $password): User
    {
        $objEmail = new Email($email);

        $user = $this->userRepository->findByEmail($objEmail->value());


        if (!$user || !Hash::check($password, $user->hashedPassword())) {
            throw new Exception('Credenciais inválidas.');
        };


        return $user;
    }
}
