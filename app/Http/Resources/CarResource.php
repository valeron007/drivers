<?php

namespace App\Http\Resources;

use App\Models\Categories;
use App\Models\Drivers;
use Database\Seeders\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "serial_number" => $this->serial_number,
            "category_id" => new CategoryResource(Categories::find($this->category_id)),
            "driver_id" => new DriverResource(Drivers::find($this->driver_id)),
        ];
    }
}
