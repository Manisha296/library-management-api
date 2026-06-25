<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'book_name'=>$this->book->title,
            'book_id'=>$this->book_id,
            'borrow_date'=>$this->borrow_date,
            'return_date'=>$this->return_date
        ];
    }
}
