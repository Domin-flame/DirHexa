<?php
declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

// Met en forme un Employee du domaine pour la réponse JSON
class EmployeeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'first_name' => $this->firstName,
            'last_name'  => $this->lastName,
            'email'      => $this->email->value,
            'phone'      => $this->phone->value,
            'department' => $this->department,
            'position'   => $this->position,
            'archived'   => $this->archived,
        ];
    }
}
