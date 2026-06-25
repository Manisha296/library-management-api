<?php

namespace App\Services;
use App\Repositories\BorrowRepository;
use Illuminate\Support\Facades\Auth;
class BorrowService
{
    /**
     * Create a new class instance.
     */
    protected $borrowRepository;

    public function __construct(BorrowRepository $borrowRepository){
        $this->borrowRepository = $borrowRepository;
    }
    public function getBorrowBooks(){
        $borrowBooks = $this->borrowRepository->getAllBooks();

        if ($borrowBooks->isEmpty()) {
            return collect();
        }
        return $borrowBooks;
    }

    public function borrowBook($request){
        $userId = Auth::id();

        if($this->borrowRepository->isBookAlreadyBorrowed($request->book_id)){
            return ['message' =>'Book already borrowed'];
        }

        $count = $this->borrowRepository->getActiveBorrowCount($userId);

        if($count >= 3){
            return ['message'=>'Borrow limit reached (maximum 3 books'];
        }

        $borrow = $this->borrowRepository->createBorrow($userId, $request->book_id);

        return [
            'message'=>'Book borrowed successfully',
            'data'=>$borrow
        ];
    }
}
