<?php

namespace App\Http\Controllers\Api;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\DashboardResource;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Http\Resources\UserResource;

class UserController extends Controller{

    protected $userService;
    public function __construct(UserService $userService){
        $this->userService = $userService;
    }

    public function newUser(StoreUserRequest $request){
        $result = $this->userService->createUser($request);

        return [
            'message'=>'User created succesfully',
            'data'=> new UserResource($result)
        ];
    }
    public function updateUser(UpdateUserRequest $request, $id){
        $result = $this->userService->updateUser($id, $request);

        if(!$result){
            return response()->json(['message'=>'User not found'], 404);
        }

        return [
            'message'=>'Userr update successfully',
            'data'=> new UserResource($result)
        ];
    }
    public function showAllUser(){
        $user = $this->userService->showAllUser();

        if($user->isEmpty()){
            return response()->json([
                'messagge'=>'No user found'
            ]);
        }
        return UserResource::collection($user);
    }
    public function showByUserId($id){
        $user = $this->userService->getUserById($id);

        if(!$user){
            return response()->json([
                'message'=>'User not found'
            ], 404);
        }
        return new UserResource($user);
    }
    public function delete($id){
        $deleted = $this->userService->deleteById($id);

        if(!$deleted){
            return response()->json([
                'message'=>'user not Found'
            ], 404);
        }
        return response()->json([
            'message'=>'user deleted successfully'
        ]);
    }
    public function dashboard($id){
        $user = $this->userService->UserById($id);

            if(!$user){
                return response()->json([
                    'message'=>'User not found'
                ], 404);
            }
        return new DashboardResource($user);
    }
}

