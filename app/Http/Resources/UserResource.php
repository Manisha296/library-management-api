<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\BorrowResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
                'id'=>$this->id,
                'name'=>$this->name,
                'email'=>$this->email,

                'total_borrowed' => $this->borrows->count(),
                'active_borrowed' => $this->borrows->whereNull('return_date')->count(),
                'borrowed_books' => BorrowResource::collection($this->whenLoaded('borrows')),
            ];
        }
    }

