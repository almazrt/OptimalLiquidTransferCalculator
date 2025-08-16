<?php

namespace App\Services;

use App\DTOs\LiquidTransferInputDTO;
use App\DTOs\OptimalTransferResultDTO;
use App\DTOs\TransferOptionDTO;

class LiquidTransferService
{
    public function calculateOptimalTransfer(LiquidTransferInputDTO $input): OptimalTransferResultDTO
    {
        $bestOption = null;
        $minTime = PHP_FLOAT_MAX;
        $totalCost = 0;

        foreach ($input->transferOptions as $option) {
            if ($option->cost <= $input->maxCost) {
                $time = $option->deploymentTime + ($input->totalVolume / $option->performance);
                if ($time < $minTime) {
                    $minTime = $time;
                    $bestOption = $option;
                    $totalCost = $option->cost;
                }
            }
        }

        return new OptimalTransferResultDTO(
            bestOption: $bestOption,
            totalTime: $minTime === PHP_FLOAT_MAX ? 0 : $minTime,
            totalCost: $totalCost
        );
    }
}
