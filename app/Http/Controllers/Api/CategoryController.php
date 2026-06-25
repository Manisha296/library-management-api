<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CategoryService;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;

class CategoryController extends Controller
{ // showing all category items

    protected $categoryService;

    public function __construct(CategoryService $categoryService){
        $this->categoryService = $categoryService;
    }

    public function showCategories(){
        $category = $this->categoryService->showCategory();

        return CategoryResource::collection($category);
    }

    public function getCategoryById($id){
        $category = $this->categoryService->getCategoryById($id);

        if(!$category){
            return response()->json([
                'Message'=> 'Id not Found'
            ]);
        }
        return new CategoryResource($category);
    }
    public function store(Request $request){
        $category = $this->categoryService->storeCategory($request);

         return [
        'message' => 'Category created successfully',
        'data' => new CategoryResource($category)
    ];

    }

    public function updateCategory(Request $request, $id){
        $category = $this->categoryService->updateCategory($id, $request);

        if(!$category){
            return response()->json(['message'=>'User not found'], 404);
        }
        return [
            'message'=>'Userr update successfully',
            'data'=> new CategoryResource($category)
        ];
    }
}
