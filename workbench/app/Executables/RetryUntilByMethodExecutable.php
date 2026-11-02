<?php

declare(strict_types=1);

namespace Workbench\App\Executables;

use DateTimeInterface;
use Havn\Executable\QueueableExecutable;

class RetryUntilByMethodExecutable
{
    use QueueableExecutable;

    public function execute(int $minutes): void
    {
        $_SERVER['_retry_until_by_method_executed'] = true;
    }

    public function retryUntil(int $minutes): DateTimeInterface
    {
        return now()->addMinutes($minutes);
    }
}
