<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\{ArchiveEmployee, CreateEmployee, DeleteEmployee, GetEmployee, SearchEmployees, UnarchiveEmployee, UpdateEmployee};
use App\Http\Resources\EmployeeResource;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Contrôleur FIN : traduit HTTP vers un cas d'usage
class EmployeeController extends Controller
{
    use HandlesDomainErrors;

    public function __construct(
        private CreateEmployee $create,
        private UpdateEmployee $update,
        private SearchEmployees $search,
        private GetEmployee $get,
        private ArchiveEmployee $archiveCase,
        private UnarchiveEmployee $unarchiveCase,
        private DeleteEmployee $delete,
    ) {}

    public function index(Request $request)
    {
        return EmployeeResource::collection($this->search->execute(
            $request->query('q'),
            $request->query('department'),
            $request->boolean('include_archived'),
        ));
    }

    public function show(int $id): Response
    {
        return $this->run(fn () => new EmployeeResource($this->get->execute($id)));
    }

    public function store(Request $request): Response
    {
        $d = $this->payload($request);
        return $this->run(fn () => new EmployeeResource($this->create->execute(
            $d['first_name'], $d['last_name'], $d['email'], $d['phone'], $d['department'], $d['position'],
        )), 201);
    }

    public function update(Request $request, int $id): Response
    {
        $d = $this->payload($request);
        return $this->run(fn () => new EmployeeResource($this->update->execute(
            $id, $d['first_name'], $d['last_name'], $d['email'], $d['phone'], $d['department'], $d['position'],
        )));
    }

    public function archive(int $id): Response
    {
        return $this->run(fn () => new EmployeeResource($this->archiveCase->execute($id)));
    }

    public function unarchive(int $id): Response
    {
        return $this->run(fn () => new EmployeeResource($this->unarchiveCase->execute($id)));
    }

    public function destroy(int $id): Response
    {
        return $this->run(function () use ($id) {
            $this->delete->execute($id);
            return response()->noContent();
        });
    }

    private function payload(Request $request): array
    {
        return $request->validate([
            'first_name' => 'required|string',
            'last_name'  => 'required|string',
            'email'      => 'required|string',
            'phone'      => 'required|string',
            'department' => 'required|string',
            'position'   => 'required|string',
        ]);
    }
}
