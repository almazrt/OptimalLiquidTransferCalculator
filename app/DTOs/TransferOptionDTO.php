<?php

namespace App\DTOs;

class TransferOptionDTO
{
    public function __construct(
        public readonly string $name,
        public readonly int $performance,
        public readonly int $deploymentTime,
        public readonly int $cost,
    ) {
    }
}
