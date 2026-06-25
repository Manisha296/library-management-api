<?php

namespace App\Repositories;
use App\Models\User;
class UserRepository
{
    /**
     * Create a new class instance.
     */
    protected $user;
    public function __construct(User $user){
        $this->user = $user;
    }
    public function createUser($request){
        return User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password),
        ]);
    }
    public function findUserById($id){
        return User::find($id);
    }
    public function updateUser($user, $request){
        $user->update([
            'name'=>$request->name ?? $user->name,
            'email'=>$request->email ?? $user->email,
            'password'=>$request->password ? bcrypt($request->password) : $user->password
        ]);
        return $user;
    }
    public function showAllUser(){
        return User::all();
    }
    public function getUserById($id){
        return User::find($id);
    }
    public function deleteById($user){
        return $user->delete();
    }
    public function getUserWithBorrows($id){
        return User::with('borrows.book.category')->find($id);
    }
}
