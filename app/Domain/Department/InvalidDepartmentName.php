<?php
declare(strict_types=1);

namespace App\Domain\Department;

use App\Domain\Shared\DomainRuleViolation;

final class InvalidDepartmentName extends DomainRuleViolation {}
