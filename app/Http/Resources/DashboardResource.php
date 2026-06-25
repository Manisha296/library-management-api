<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResourceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $borrows = $this['borrows'];
        return [
            'user'=>[
                'id'=>$this->id,
                'name'=>$this->name,
                'email'=>$this->email,
            ],
            'total_borrowed'=>$borrows->count(),
            'active_borrowed'=>$borrows->whereNull('return_date')->count(),
            'returned_books' => $borrows->whereNotNull('return_date')->count(),
            'borrowed_books' => $borrows->map(function ($borrow) {
                return[
                     'book_name' => $borrow->book->title ?? null,
                    'category' => $borrow->book->category->name ?? null,
                    'borrow_date' => $borrow->borrow_date,
                    'return_date' => $borrow->return_date,
                ];
            }),
        ];
    }
}
