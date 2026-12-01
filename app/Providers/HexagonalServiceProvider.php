<?php
declare(strict_types=1);

namespace App\Providers;

use App\Domain\Employee\EmployeeRepository;
use App\Infrastructure\Persistence\EloquentEmployeeRepository;
use Illuminate\Support\ServiceProvider;

// Équivalent de ton Container.php : le seul endroit qui relie port et adaptateur
class HexagonalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EmployeeRepository::class, EloquentEmployeeRepository::class);
    }
}
