<?php

declare(strict_types=1);

namespace App\Multitrack\License;

use Closure;
use Tempest\Database\Database;
use Throwable;

/**
 * Runs a callback in a database transaction. Unlike Database::withinTransaction(), exceptions are rethrown instead of swallowed.
 */
final readonly class Transaction
{
    public function __construct(
        private Database $database,
    ) {}

    /**
     * @template T
     * @param Closure(): T $callback
     * @return T
     */
    public function run(Closure $callback): mixed
    {
        $result = null;
        $error = null;

        $this->database->withinTransaction(function () use ($callback, &$result, &$error): void {
            try {
                $result = $callback();
            } catch (Throwable $throwable) {
                $error = $throwable;

                throw $throwable;
            }
        });

        if ($error !== null) {
            throw $error;
        }

        return $result;
    }
}
