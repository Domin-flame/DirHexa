<?php
declare(strict_types=1);

namespace App\Domain\Shared;

// Une ressource demandée n'existe pas (traduit en HTTP 404)
class NotFound extends DomainRuleViolation {}
