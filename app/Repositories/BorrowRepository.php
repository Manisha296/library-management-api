<?php

namespace App\Repositories;
use App\Models\Borrow;
class BorrowRepository
{
    /**
     * Create a new class instance.
     */
    public function getAllBooks(){
        return Borrow::all();
    }

    public function isBookAlreadyBorrowed($bookId){
        return Borrow::where('book_id', $bookId)
                ->whereNull('return_date')
                ->exists();
    }
    public function getActiveBorrowCount($userId){
        return Borrow::where('user_id','user_id')
            ->whereNull('return_date')
            ->count();
    }
    public function createBorrow($userId, $bookId){
        return Borrow::create([
            'user_id'=>$userId,
            'book_id'=>$bookId,
            'borrow_date'=>now(),
            'return_date'=>null,
        ]);
    }
}
