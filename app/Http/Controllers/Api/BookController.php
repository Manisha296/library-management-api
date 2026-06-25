<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Services\BookService;
use App\Http\Requests\StoreBookRequest;
use Illuminate\Http\Request;
use App\Http\Resources\BookResource;
class BookController extends Controller
{
    protected $bookService;

    public function __construct(BookService $bookService){
        $this->bookService = $bookService;
    }

    public function bookget(){
        $limit = request('limit', 3);
        $books = $this->bookService->getBooks($limit);

        return BookResource::collection($books);
    }

    public function bookwithcategory(){
        $books = $this->bookService->getBooksWithCategory();

        return BookResource::collection($books);
    }
    public function store(StoreBookRequest $request){
        $result = $this->bookService->createBook($request);

        return [
            'message'=> 'Book created successfully',
            'data'=> new BookResource($result)
        ];
    }
}
