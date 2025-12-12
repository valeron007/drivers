<?php

namespace App\Http\Resources;

use App\Models\Car;
use App\Models\Employees;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RideResource extends JsonResource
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
            "scheduled_time" => $this->scheduled_time,
            "employee" => new EmployeeResource(Employees::find($this->employee_id)),
            "car" => new CarResource(Car::find($this->car_id))
        ];
    }
}
