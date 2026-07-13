<?php

namespace App\Exceptions;

use RuntimeException;

class BlockonomicsException extends RuntimeException
{
    public function __construct(
        string $message,
        private readonly int $responseStatus = 502,
    ) {
        parent::__construct($message);
    }

    public function responseStatus(): int
    {
        return $this->responseStatus;
    }
}
