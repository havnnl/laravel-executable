# Changelog

All notable changes to `laravel-executable` will be documented in this file.

## v1.3.2 - 2026-12-24

- Fix retried jobs failing immediately when `retryUntil()` had expired
- Fix unknown named arguments being silently ignored by `execute()` instead of throwing an error
- Fix duplicate named arguments silently shifting positional ones in `execute()` instead of throwing an error

## v1.3.1 - 2026-05-27

- Fix named arguments being silently dropped after a skipped optional parameter

## v1.3.0 - 2026-05-08

- Add support for Laravel 13 queue attributes (`#[Tries]`, `#[Timeout]`, `#[Backoff]`, `#[Queue]`, `#[Connection]`, `#[Delay]`, `#[MaxExceptions]`, `#[FailOnTimeout]`, `#[DeleteWhenMissingModels]`, `#[UniqueFor]`, `#[WithoutRelations]`)

## v1.2.1 - 2026-03-06

- Fix container resolving optional parameters that weren't passed

## v1.2.0 - 2026-03-05

- Add concurrency limiting via `concurrencyLimit()` method or `#[ConcurrencyLimit]` attribute
- Add `#[ExecuteInTransaction]` attribute as alternative to `ShouldExecuteInTransaction` interface
- Add `PushedJob::assertHasConcurrencyLimit()` and `PushedJob::assertExecutesInTransaction()` assertions
- Improve variadic parameter support on execute()

## v1.1.0 - 2026-02-25

- Add PHPStan extension to resolve execute() return types
- Add Laravel 13 support

## v1.0.1 - 2026-02-24

- Fix destructor assertions silenced by reference cycle in with()/withArgs()

## v1.0.0 - 2026-02-23

Initial release
