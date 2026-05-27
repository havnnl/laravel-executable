<?php

declare(strict_types=1);

namespace Workbench\App\Executables;

use Havn\Executable\QueueableExecutable;

class OptionalParamsExecutable
{
    use QueueableExecutable;

    public function execute(string $first = 'd1', string $second = 'd2', string $third = 'd3'): string
    {
        return $first.'|'.$second.'|'.$third;
    }
}
