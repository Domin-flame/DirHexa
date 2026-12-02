<?php
declare(strict_types=1);

namespace App\Providers;

use App\Domain\Department\DepartmentRepository;
use App\Domain\Employee\EmployeeRepository;
use App\Infrastructure\Persistence\{EloquentDepartmentRepository, EloquentEmployeeRepository};
use Illuminate\Support\ServiceProvider;

// Équivalent de ton Container.php : le seul endroit qui relie ports et adaptateurs
class HexagonalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EmployeeRepository::class, EloquentEmployeeRepository::class);
        $this->app->bind(DepartmentRepository::class, EloquentDepartmentRepository::class);
    }
}
