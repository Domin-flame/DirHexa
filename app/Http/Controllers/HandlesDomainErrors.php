<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Shared\{Conflict, DomainRuleViolation, NotFound};
use Illuminate\Http\Resources\Json\JsonResource;
use Symfony\Component\HttpFoundation\Response;

// Traduit les erreurs métier en codes HTTP : 404, 409 ou 422
trait HandlesDomainErrors
{
    private function run(callable $action, int $status = 200): Response
    {
        try {
            $result = $action();
            return $result instanceof JsonResource
                ? $result->response()->setStatusCode($status)
                : $result;
        } catch (NotFound $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        } catch (Conflict $e) {
            return response()->json(['error' => $e->getMessage()], 409);
        } catch (DomainRuleViolation $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
