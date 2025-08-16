<?php

namespace App\DTOs;

class LiquidTransferInputDTO
{
    /**
     * @param int $totalVolume
     * @param int $maxCost
     * @param TransferOptionDTO[] $transferOptions
     */
    public function __construct(
        public readonly int $totalVolume,
        public readonly int $maxCost,
        public readonly array $transferOptions,
    ) {
    }
}
