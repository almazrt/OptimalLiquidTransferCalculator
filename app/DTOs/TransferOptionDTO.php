<?php

namespace App\DTOs;

/**
 * DTO для одного варианта транспортировки жидкости.
 * Описывает характеристики конкретного способа перекачки.
 */
class TransferOptionDTO
{
    /**
     * @param string $name Название варианта транспортировки.
     * @param int $performance Производительность в литрах в минуту.
     * @param int $deploymentTime Время на развертывание в минутах.
     * @param int $cost Единовременные расходы на использование данного варианта.
     */
    public function __construct(
        public readonly string $name,
        public readonly int $performance,
        public readonly int $deploymentTime,
        public readonly int $cost,
    ) {
    }
}
