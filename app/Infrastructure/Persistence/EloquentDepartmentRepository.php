<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Department\{Department, DepartmentRepository};

final class EloquentDepartmentRepository implements DepartmentRepository
{
    public function save(Department $department): Department
    {
        if ($department->id === null) {
            $model = DepartmentModel::create(['name' => $department->name]);
        } else {
            $model = DepartmentModel::findOrFail($department->id);
            $model->update(['name' => $department->name]);
        }
        return $this->toDomain($model);
    }

    public function findById(int $id): ?Department
    {
        $model = DepartmentModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByName(string $name): ?Department
    {
        $model = DepartmentModel::whereRaw('lower(name) = ?', [mb_strtolower(trim($name))])->first();
        return $model ? $this->toDomain($model) : null;
    }

    public function all(): array
    {
        return DepartmentModel::orderBy('name')->get()
            ->map(fn (DepartmentModel $m) => $this->toDomain($m))->all();
    }

    public function delete(int $id): void
    {
        DepartmentModel::whereKey($id)->delete();
    }

    private function toDomain(DepartmentModel $m): Department
    {
        return new Department((int) $m->id, $m->name);
    }
}
