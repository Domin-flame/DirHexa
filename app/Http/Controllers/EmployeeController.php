<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\{ArchiveEmployee, CreateEmployee, GetEmployee, SearchEmployees};
use App\Domain\Employee\{DomainRuleViolation, DuplicateEmail, EmployeeNotFound};
use App\Http\Resources\EmployeeResource;
use Illuminate\Http\{JsonResponse, Request};

// Contrôleur FIN : traduit HTTP vers un cas d'usage, puis les erreurs métier vers des codes HTTP
class EmployeeController extends Controller
{
    public function __construct(
        private CreateEmployee $create,
        private SearchEmployees $search,
        private GetEmployee $get,
        private ArchiveEmployee $archiveCase,
    ) {}

    public function index(Request $request)
    {
        $employees = $this->search->execute(
            $request->query('q'),
            $request->query('department'),
            $request->boolean('include_archived'),
        );
        return EmployeeResource::collection($employees);
    }

    public function show(int $id): JsonResponse
    {
        return $this->run(fn () => new EmployeeResource($this->get->execute($id)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name' => 'required|string',
            'last_name'  => 'required|string',
            'email'      => 'required|string',
            'phone'      => 'required|string',
            'department' => 'required|string',
            'position'   => 'required|string',
        ]);

        return $this->run(fn () => new EmployeeResource($this->create->execute(
            $data['first_name'], $data['last_name'], $data['email'],
            $data['phone'], $data['department'], $data['position'],
        )), 201);
    }

    public function archive(int $id): JsonResponse
    {
        return $this->run(fn () => new EmployeeResource($this->archiveCase->execute($id)));
    }

    private function run(callable $action, int $status = 200): JsonResponse
    {
        try {
            return $action()->response()->setStatusCode($status);
        } catch (EmployeeNotFound $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        } catch (DuplicateEmail $e) {
            return response()->json(['error' => $e->getMessage()], 409);
        } catch (DomainRuleViolation $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
