<?php
declare(strict_types=1);

namespace App\Domain\Shared;

// Base de toutes les erreurs métier : l'adaptateur HTTP n'a qu'à l'attraper
class DomainRuleViolation extends \DomainException {}
