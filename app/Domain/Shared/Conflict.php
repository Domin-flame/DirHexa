<?php
declare(strict_types=1);

namespace App\Domain\Shared;

// L'action est en conflit avec l'état actuel (traduit en HTTP 409)
class Conflict extends DomainRuleViolation {}
