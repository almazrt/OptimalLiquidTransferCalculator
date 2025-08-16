<?php

namespace App\DTOs;

class OptimalTransferResultDTO
{
    public function __construct(
        public readonly ?TransferOptionDTO $bestOption,
        public readonly float $totalTime,
        public readonly int $totalCost,
    ) {
    }
}
