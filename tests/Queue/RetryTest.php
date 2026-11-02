<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Workbench\App\Executables\RetryUntilByMethodExecutable;

beforeEach(function () {
    config()->set('queue.default', 'database');
    config()->set('queue.connections.database.connection', 'testing');
    config()->set('queue.failed.driver', 'database-uuids');
    config()->set('queue.failed.database', 'testing');

    Schema::create('jobs', function (Blueprint $table) {
        $table->id();
        $table->string('queue')->index();
        $table->longText('payload');
        $table->unsignedTinyInteger('attempts');
        $table->unsignedInteger('reserved_at')->nullable();
        $table->unsignedInteger('available_at');
        $table->unsignedInteger('created_at');
    });

    Schema::create('failed_jobs', function (Blueprint $table) {
        $table->id();
        $table->string('uuid')->unique();
        $table->text('connection');
        $table->text('queue');
        $table->longText('payload');
        $table->longText('exception');
        $table->timestamp('failed_at')->useCurrent();
    });

    Carbon::setTestNow(now()->startOfSecond());
});

afterEach(function () {
    unset($_SERVER['_retry_until_by_method_executed']);
});

function queuedRetryUntil(): ?int
{
    return json_decode(DB::table('jobs')->value('payload'), true)['retryUntil'];
}

it('runs a retried job whose retry until method had expired', function () {
    RetryUntilByMethodExecutable::onQueue()->execute(10);

    Carbon::setTestNow(now()->addMinutes(11));
    Artisan::call('queue:work', ['--once' => true]);

    expect(DB::table('failed_jobs')->count())->toBe(1)
        ->and($_SERVER['_retry_until_by_method_executed'] ?? false)->toBeFalse();

    Artisan::call('queue:retry', ['id' => ['all']]);

    expect(queuedRetryUntil())->toBe(now()->addMinutes(10)->getTimestamp());

    Artisan::call('queue:work', ['--once' => true]);

    expect(DB::table('failed_jobs')->count())->toBe(0)
        ->and(DB::table('jobs')->count())->toBe(0)
        ->and($_SERVER['_retry_until_by_method_executed'])->toBeTrue();
});

it('keeps the retry until set on dispatch when retrying', function () {
    $retryUntil = now()->addMinutes(5);

    RetryUntilByMethodExecutable::onQueue()->shouldRetryUntil($retryUntil)->execute(10);

    Carbon::setTestNow(now()->addMinutes(6));
    Artisan::call('queue:work', ['--once' => true]);
    Artisan::call('queue:retry', ['id' => ['all']]);

    expect(queuedRetryUntil())->toBe($retryUntil->getTimestamp());
});
