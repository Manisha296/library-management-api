<?php

namespace App\Repositories;
use App\Models\Book;

class BookRepository
{
    /**
     * Create a new class instance.
     */
   public function getPaginatedBooks($limit = 3)
    {
        return Book::paginate($limit);
    }

    public function getBooksWithCategory()
    {
        return Book::with('category')->get();
    }
    public function createBook($request){
        return Book::create([
            'title'=>$request->title,
            'author'=>$request->author,
            'category_id'=>$request->category_id,
        ]);
    }
}
