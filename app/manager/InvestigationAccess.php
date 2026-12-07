<?php
declare(strict_types=1);
namespace Sinapses\Manager;

use Closure;
use Throwable;

/**
 * Adapts trusted Manager identity and capability resolvers to InvestigationService.
 * The integration must verify Manager authentication and CSRF before dispatch.
 * This class neither authenticates nor accepts an identity from request data.
 */
final class InvestigationAccess {
    private Closure $sessionPrincipal;
    private Closure $capabilityAllows;

    public function __construct(callable $sessionPrincipal, callable $capabilityAllows) {
        $this->sessionPrincipal = Closure::fromCallable($sessionPrincipal);
        $this->capabilityAllows = Closure::fromCallable($capabilityAllows);
    }

    public function principal(): ?string {
        try {
            $actor = ($this->sessionPrincipal)();
        } catch (Throwable) {
            return null;
        }
        return is_string($actor) && preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._@:-]{0,127}$/D', $actor) === 1
            ? $actor : null;
    }

    public function allows(string $actor, string $action, ?array $record): bool {
        if ($actor !== $this->principal() || !in_array($action, [
            'window.create', 'window.read', 'window.write', 'window.history',
        ], true)) {
            return false;
        }

        if ($record === null) {
            // Only creation and the non-record read precheck can occur without a record.
            if ($action !== 'window.create' && $action !== 'window.read') {
                return false;
            }
        } else {
            $payload = $record['payload'] ?? null;
            if ($action === 'window.create' || ($record['kind'] ?? null) !== 'window' ||
                !is_array($payload) || ($payload['visibility'] ?? null) !== 'private' ||
                ($payload['approval'] ?? null) !== 'draft' || ($payload['created_by'] ?? null) !== $actor) {
                return false;
            }
        }

        try {
            return ($this->capabilityAllows)($actor, $action) === true;
        } catch (Throwable) {
            return false;
        }
    }
}
