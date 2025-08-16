<?php

namespace App\DTOs;

/**
 * DTO для входных данных о задаче перекачки жидкости.
 * Используется для передачи данных в сервис расчета.
 */
class LiquidTransferInputDTO
{
    /**
     * @param int $totalVolume Суммарный объем жидкости для перекачки.
     * @param int $maxCost Максимальная допустимая сумма расходов.
     * @param TransferOptionDTO[] $transferOptions Массив с доступными вариантами транспортировки.
     */
    public function __construct(
        public readonly int $totalVolume,
        public readonly int $maxCost,
        public readonly array $transferOptions,
    ) {
    }
}
