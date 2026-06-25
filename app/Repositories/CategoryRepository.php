<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository
{
    /**
     * Create a new class instance.
     */

    public function showAllCategory(){
        return Category::all();

    }
    public function categoryById($id){
        return Category::find($id);
    }
    public function storeCategory($request){
        return Category::create([
            'name'=>$request->name,
        ]);
    }
    public function updateCategory($category, $request){
        $category->update([
            'name'=>$request->name ?? $category->name,
        ]);
        return $category;
    }
}
