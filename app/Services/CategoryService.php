<?php

namespace App\Services;

use App\Repositories\CategoryRepository;

class CategoryService
{
    /**
     * Create a new class instance.
     */
    protected $categoryRepository;
    public function __construct(CategoryRepository $categoryRepository){
        $this->categoryRepository = $categoryRepository;
    }
    public function showCategory(){
        return $this->categoryRepository->showAllCategory();
    }

    public function getCategoryById($id){
        return $this->categoryRepository->categoryById($id);
    }

    public function storeCategory($request){
        $request->validate([
           'name' =>'required|string|max:255',
        ]);
        return $this->categoryRepository->storeCategory($request);
    }
    public function updateCategory($id , $request){
        $category = $this->categoryRepository->categoryById($id);
            if(!$category){
                return null;
            }
            return $this->categoryRepository->updateCategory($category, $request);
        }
    }

