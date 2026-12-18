<?php
declare(strict_types=1);

namespace Bungalows;

use RuntimeException;

final class ReservationRefusee extends RuntimeException
{
    /**
     * @param list<string> $erreurs
     */
    public function __construct(public readonly array $erreurs, ?\Throwable $previous = null)
    {
        parent::__construct(implode("\n", $erreurs), 0, $previous);
    }
}
