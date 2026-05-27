<?php

declare(strict_types=1);

namespace Workbench\App\Executables;

use Havn\Executable\QueueableExecutable;

class OptionalParamsWithVariadicExecutable
{
    use QueueableExecutable;

    public function execute(string $first = 'd1', string $second = 'd2', string ...$rest): string
    {
        return $first.'|'.$second.'|'.implode(',', $rest);
    }
}
