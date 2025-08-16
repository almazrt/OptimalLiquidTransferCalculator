<?php

namespace App\Services;

use App\DTOs\LiquidTransferInputDTO;
use App\DTOs\TransferOptionDTO;
use Illuminate\Support\Facades\File;

/**
 * Сервис для парсинга JSON данных о перекачке жидкости.
 */
class JsonParserService
{
    /**
     * Парсит JSON-файл и возвращает DTO с входными данными.
     *
     * @param string $filePath Путь к JSON-файлу.
     * @return LiquidTransferInputDTO DTO с данными для расчета.
     */
    public function parse(string $filePath): LiquidTransferInputDTO
    {
        // Чтение и декодирование JSON-файла
        $data = json_decode(File::get($filePath), true);

        // Инициализация массива для вариантов транспортировки
        $transferOptions = [];
        // Обход вариантов транспортировки из JSON-данных
        foreach ($data['Варианты транспортировки'] as $option) {
            // Создание и добавление DTO для каждого варианта
            $transferOptions[] = new TransferOptionDTO(
                name: $option['Название'],
                performance: $option['Производительность (литров в минуту)'],
                deploymentTime: $option['Время развёртывания (минуты)'],
                cost: $option['Единовременные расходы']
            );
        }

        // Создание и возврат DTO с общими данными о задаче
        return new LiquidTransferInputDTO(
            totalVolume: $data['Суммарный объем'],
            maxCost: $data['Максимальная сумма расходов'],
            transferOptions: $transferOptions
        );
    }
}
