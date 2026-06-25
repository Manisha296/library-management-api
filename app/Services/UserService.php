<?php

namespace App\Services;
use App\Repositories\UserRepository;
class UserService
{
    /**
     * Create a new class instance.
     */
    protected $userRepository;

    public function __construct(UserRepository $userRepository){
        $this->userRepository = $userRepository;
    }
    public function createUser($request){
        return $this->userRepository->createUser($request);
    }
    public function updateUser($id, $request){
        $user = $this->userRepository->FindUserById($id);

        if(!$user){
            return null;
        }
        return $this->userRepository->updateUser($user, $request);

    }
    public function showAllUser(){
        return $this->userRepository->showAllUser();
    }
    public function getUserById($id){
        return $this->userRepository->getUserById($id);
    }
    public function deleteById($id){
        $user = $this->userRepository->FindUserById($id);
        if(!$user){
            return false;
        }
        return $this->userRepository->deleteById($user);
    }
    public function UserById($id){
        return $this->userRepository->getUserWithBorrows($id);
    }
}

