<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\{CreateDepartment, DeleteDepartment, ListDepartments};
use App\Http\Resources\DepartmentResource;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DepartmentController extends Controller
{
    use HandlesDomainErrors;

    public function __construct(
        private ListDepartments $list,
        private CreateDepartment $create,
        private DeleteDepartment $delete,
    ) {}

    public function index()
    {
        return DepartmentResource::collection($this->list->execute());
    }

    public function store(Request $request): Response
    {
        $data = $request->validate(['name' => 'required|string']);
        return $this->run(fn () => new DepartmentResource($this->create->execute($data['name'])), 201);
    }

    public function destroy(int $id): Response
    {
        return $this->run(function () use ($id) {
            $this->delete->execute($id);
            return response()->noContent();
        });
    }
}
