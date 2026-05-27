<?php

declare(strict_types=1);

use Havn\Executable\Jobs\ExecutableJob;
use Illuminate\Support\Facades\Queue;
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
