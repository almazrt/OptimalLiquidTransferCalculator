<?php

namespace App\Services;

use App\DTOs\LiquidTransferInputDTO;
use App\DTOs\OptimalTransferResultDTO;

/**
 * Сервис для расчета оптимального варианта перекачки жидкости.
 */
class LiquidTransferService
{
    /**
     * Рассчитывает оптимальный вариант транспортировки жидкости.
     *
     * @param LiquidTransferInputDTO $input Входные данные для расчета.
     * @return OptimalTransferResultDTO Результат с оптимальным вариантом.
     */
    public function calculateOptimalTransfer(LiquidTransferInputDTO $input): OptimalTransferResultDTO
    {
        // Инициализация переменных для поиска лучшего варианта
        $bestOption = null; // Лучший вариант
        $minTime = PHP_FLOAT_MAX; // Минимальное время, изначально максимальное значение
        $totalCost = 0; // Итоговая стоимость

        // Обход всех доступных вариантов транспортировки
        foreach ($input->transferOptions as $option) {
            // Проверка, не превышает ли стоимость варианта максимальную сумму
            if ($option->cost <= $input->maxCost) {
                // Расчет общего времени на перекачку
                $time = $option->deploymentTime + ($input->totalVolume / $option->performance);
                // Если текущее время меньше минимального найденного
                if ($time < $minTime) {
                    // Обновляем минимальное время
                    $minTime = $time;
                    // Сохраняем текущий вариант как лучший
                    $bestOption = $option;
                    // Сохраняем стоимость лучшего варианта
                    $totalCost = $option->cost;
                }
            }
        }

        // Возвращаем DTO с результатом
        return new OptimalTransferResultDTO(
            bestOption: $bestOption,
            // Если минимальное время не изменилось, значит подходящих вариантов не найдено
            totalTime: $minTime === PHP_FLOAT_MAX ? 0 : $minTime,
            totalCost: $totalCost
        );
    }
}
