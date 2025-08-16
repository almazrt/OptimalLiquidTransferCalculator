<?php

namespace App\Console\Commands;

use App\Services\JsonParserService;
use App\Services\LiquidTransferService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TransferLiquidCommand extends Command
{
    /**
     * Имя и сигнатура консольной команды.
     *
     * @var string
     */
    protected $signature = 'liquid:transfer {path? : Путь к JSON файлу}';

    /**
     * Описание консольной команды.
     *
     * @var string
     */
    protected $description = 'Рассчитывает оптимальный вариант перекачки жидкости на основе входного JSON файла.';

    /**
     * Выполнить консольную команду.
     */
    public function handle(JsonParserService $parserService, LiquidTransferService $transferService)
    {
        $filePath = $this->argument('path') ?? 'liquid-transfer.example.json';

        if (!File::exists($filePath)) {
            $this->error("Файл не найден: {$filePath}");
            return 1;
        }

        $this->info("Обработка файла: {$filePath}");

        try {
            $inputDTO = $parserService->parse($filePath);
            $resultDTO = $transferService->calculateOptimalTransfer($inputDTO);

            if ($resultDTO->bestOption) {
                $this->line('Найден оптимальный вариант транспортировки:');
                $this->table(
                    ['Параметр', 'Значение'],
                    [
                        ['Название', $resultDTO->bestOption->name],
                        ['Производительность (л/мин)', $resultDTO->bestOption->performance],
                        ['Время развертывания (мин)', $resultDTO->bestOption->deploymentTime],
                        ['Стоимость', $resultDTO->bestOption->cost],
                        ['Общая стоимость', $resultDTO->totalCost],
                        ['Общее время (мин)', round($resultDTO->totalTime, 2)],
                    ]
                );
            } else {
                $this->warn('Не найден подходящий вариант транспортировки в рамках заданных ограничений.');
            }

            return 0;
        } catch (\Exception $e) {
            $this->error('Произошла ошибка: ' . $e->getMessage());
            return 1;
        }
    }
}
