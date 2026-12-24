<?php

declare(strict_types=1);

use Havn\Executable\Jobs\ExecutableJob;
use Illuminate\Support\Facades\Queue;
use Workbench\App\Executables\DynamicInjection\FullSignatureExecutable;
use Workbench\App\Executables\OptionalParamsExecutable;
use Workbench\App\Executables\OptionalParamsWithVariadicExecutable;

describe('execute() called with a named arg after a skipped optional parameter', function () {
    it('preserves the named arg via sync execution', function () {
        $result = OptionalParamsExecutable::sync()->execute(second: 'B');

        expect($result)->toBe('d1|B|d3');
    });

    it('preserves the named arg via queue dispatch', function () {
        Queue::fake();

        OptionalParamsExecutable::onQueue()->execute(second: 'B');

        Queue::assertPushed(function (ExecutableJob $job) {
            return expect($job->handle())->toBe('d1|B|d3');
        });
    });

    it('preserves the named arg via test mode', function () {
        $result = OptionalParamsExecutable::test()->execute(second: 'B');

        expect($result)->toBe('d1|B|d3');
    });
});

describe('execute() argument resolution with named args and gaps', function () {
    it('passes only a trailing named arg of a three-param signature', function () {
        $result = OptionalParamsExecutable::sync()->execute(third: 'T');

        expect($result)->toBe('d1|d2|T');
    });

    it('fills the middle param with its default when first and last are named', function () {
        $result = OptionalParamsExecutable::sync()->execute(first: 'F', third: 'T');

        expect($result)->toBe('F|d2|T');
    });

    it('combines a positional first arg with a trailing named arg', function () {
        $result = OptionalParamsExecutable::sync()->execute('F', third: 'T');

        expect($result)->toBe('F|d2|T');
    });

    it('preserves a named arg when execute has a trailing variadic', function () {
        $result = OptionalParamsWithVariadicExecutable::sync()->execute(second: 'B');

        expect($result)->toBe('d1|B|');
    });
});

describe('execute() called with an unknown named argument', function () {
    it('throws when an optional parameter is misnamed', function (Closure $pendingExecution) {
        expect(fn () => $pendingExecution()->execute(first: 'F', secondd: 'B'))
            ->toThrow(Error::class, 'Unknown named parameter $secondd');
    })->with([
        'sync' => fn () => OptionalParamsExecutable::sync(),
        'queue' => fn () => OptionalParamsExecutable::onQueue(),
        'prepare' => fn () => OptionalParamsExecutable::prepare(),
        'test' => fn () => OptionalParamsExecutable::test(),
    ]);

    it('throws when a required parameter is misnamed', function () {
        expect(fn () => FullSignatureExecutable::sync()->execute(orderIdd: 'ORD-1', amount: 100))
            ->toThrow(Error::class, 'Unknown named parameter $orderIdd');
    });

    it('does not push a job', function () {
        Queue::fake();

        expect(fn () => OptionalParamsExecutable::onQueue()->execute(secondd: 'B'))->toThrow(Error::class);

        Queue::assertNothingPushed();
    });

    it('does not throw when execute has a variadic parameter', function () {
        expect(fn () => OptionalParamsWithVariadicExecutable::sync()->execute(first: 'F', extra: 'E'))
            ->not->toThrow(Error::class);
    });
});

describe('execute() called with a named argument that overwrites a positional one', function () {
    it('throws', function (Closure $pendingExecution) {
        expect(fn () => $pendingExecution()->execute('A', first: 'B'))
            ->toThrow(Error::class, 'Named parameter $first overwrites previous argument');
    })->with([
        'sync' => fn () => OptionalParamsExecutable::sync(),
        'queue' => fn () => OptionalParamsExecutable::onQueue(),
        'prepare' => fn () => OptionalParamsExecutable::prepare(),
        'test' => fn () => OptionalParamsExecutable::test(),
    ]);

    it('throws when execute has a variadic parameter', function () {
        expect(fn () => OptionalParamsWithVariadicExecutable::sync()->execute('A', 'B', 'C', second: 'D'))
            ->toThrow(Error::class, 'Named parameter $second overwrites previous argument');
    });
});
