<?php

namespace App\Http\Controllers\Api;
use App\Services\BorrowService;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReturnBookRequest;
use App\Http\Resources\BorrowResource;
use App\Http\Requests\BorrowBookRequest;
use Illuminate\Http\Request;
use App\Models\Borrow;

class BorrowController extends Controller
{

protected $borrowService;
    public function __construct(BorrowService $borrowService){
        $this->borrowService = $borrowService;
        }

    public function borrowedBooks(){
           $borrowbook = $this->borrowService->getBorrowBooks();

           return BorrowResource::collection($borrowbook);
        }
    // public function returnBook(){
    //     $returndate = $this->borrowService->getReturnDate();

    //     return BorrowResource::collection($returndate);
    //     }

    public function borrowBook(BorrowBookRequest $request){
        $result = $this->borrowService->borrowBook($request);
        return response()->json($result);
    }
    }
