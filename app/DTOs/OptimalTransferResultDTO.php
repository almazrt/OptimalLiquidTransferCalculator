<?php

namespace App\DTOs;

/**
 * DTO для результата расчета оптимального варианта перекачки.
 * Содержит лучший найденный вариант и итоговые показатели.
 */
class OptimalTransferResultDTO
{
    /**
     * @param TransferOptionDTO|null $bestOption Оптимальный вариант транспортировки (или null, если не найден).
     * @param float $totalTime Общее время, затраченное на перекачку с учетом развертывания.
     * @param int $totalCost Итоговая стоимость выбранного варианта.
     */
    public function __construct(
        public readonly ?TransferOptionDTO $bestOption,
        public readonly float $totalTime,
        public readonly int $totalCost,
    ) {
    }
}
