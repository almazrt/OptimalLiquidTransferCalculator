<?php

namespace App\Services;

use App\DTOs\LiquidTransferInputDTO;
use App\DTOs\TransferOptionDTO;
use Illuminate\Support\Facades\File;

class JsonParserService
{
    public function parse(string $filePath): LiquidTransferInputDTO
    {
        $data = json_decode(File::get($filePath), true);

        $transferOptions = [];
        foreach ($data['Варианты транспортировки'] as $option) {
            $transferOptions[] = new TransferOptionDTO(
                name: $option['Название'],
                performance: $option['Производительность (литров в минуту)'],
                deploymentTime: $option['Время развёртывания (минуты)'],
                cost: $option['Единовременные расходы']
            );
        }

        return new LiquidTransferInputDTO(
            totalVolume: $data['Суммарный объем'],
            maxCost: $data['Максимальная сумма расходов'],
            transferOptions: $transferOptions
        );
    }
}
