<?php

namespace App\Services;
use App\Repositories\BookRepository;
class BookService
{
    /**
     * Create a new class instance.
     */
    protected $bookRepository;

    public function __construct(BookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }
    public function getBooks($limit)
    {
        return $this->bookRepository->getPaginatedBooks($limit);
    }

    public function getBooksWithCategory()
    {
        return $this->bookRepository->getBooksWithCategory();
    }
    public function createBook($request){
        return $this->bookRepository->createBook($request);
    }
}
