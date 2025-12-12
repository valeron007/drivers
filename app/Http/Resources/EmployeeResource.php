<?php

namespace App\Http\Resources;

use App\Models\JobTitle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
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
            "user_id" => new UserResource(User::find($this->user_id)),
            "job_title_id" => new JobTitleResource(JobTitle::find($this->job_title_id)),
        ];
    }
}
