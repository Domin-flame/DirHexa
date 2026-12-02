<?php
declare(strict_types=1);

namespace App\Domain\Employee;

use App\Domain\Shared\DomainRuleViolation;

final class InvalidEmployeeData extends DomainRuleViolation {}
