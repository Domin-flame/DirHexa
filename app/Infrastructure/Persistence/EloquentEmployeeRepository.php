<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Employee\{Email, Employee, EmployeeRepository, PhoneNumber};

// ADAPTATEUR de sortie : traduit le port en requêtes Eloquent
final class EloquentEmployeeRepository implements EmployeeRepository
{
    public function save(Employee $employee): Employee
    {
        $data = [
            'first_name' => $employee->firstName,
            'last_name'  => $employee->lastName,
            'email'      => $employee->email->value,
            'phone'      => $employee->phone->value,
            'department' => $employee->department,
            'position'   => $employee->position,
            'archived'   => $employee->archived,
        ];

        if ($employee->id === null) {
            $model = EmployeeModel::create($data);
        } else {
            $model = EmployeeModel::findOrFail($employee->id);
            $model->update($data);
        }

        return $this->toDomain($model);
    }

    public function findById(int $id): ?Employee
    {
        $model = EmployeeModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByEmail(Email $email): ?Employee
    {
        $model = EmployeeModel::where('email', $email->value)->first();
        return $model ? $this->toDomain($model) : null;
    }

    public function search(?string $query, ?string $department, bool $includeArchived): array
    {
        $builder = EmployeeModel::query()->orderBy('last_name')->orderBy('first_name');

        if (!$includeArchived) {
            $builder->where('archived', false);
        }
        if ($department !== null && $department !== '') {
            $builder->where('department', $department);
        }
        if ($query !== null && trim($query) !== '') {
            $like = '%' . trim($query) . '%';
            $builder->where(fn ($w) => $w
                ->where('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('email', 'like', $like));
        }

        return $builder->get()->map(fn (EmployeeModel $m) => $this->toDomain($m))->all();
    }

    public function delete(int $id): void
    {
        EmployeeModel::whereKey($id)->delete();
    }

    public function countInDepartment(string $department): int
    {
        return EmployeeModel::where('department', $department)->count();
    }

    private function toDomain(EmployeeModel $m): Employee
    {
        return new Employee(
            (int) $m->id, $m->first_name, $m->last_name,
            new Email($m->email), new PhoneNumber($m->phone),
            $m->department, $m->position, (bool) $m->archived,
        );
    }
}
