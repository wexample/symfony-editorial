<?php

namespace Wexample\SymfonyEditorial\Tests\Fixtures\App;

use Wexample\SymfonyContent\WexampleSymfonyContentBundle;
use Wexample\SymfonyEditorial\WexampleSymfonyEditorialBundle;
use Wexample\SymfonyMedia\WexampleSymfonyMediaBundle;
use Wexample\SymfonyPerson\WexampleSymfonyPersonBundle;
use Wexample\SymfonyTesting\Tests\Fixtures\AbstractFixtureKernel;

class AppKernel extends AbstractFixtureKernel
{
    protected function getFixtureDir(): string
    {
        return __DIR__;
    }

    protected function getExtraBundles(): iterable
    {
        return [
            new WexampleSymfonyContentBundle(),
            new WexampleSymfonyMediaBundle(),
            new WexampleSymfonyPersonBundle(),
            new WexampleSymfonyEditorialBundle(),
        ];
    }

    protected function getConfigFiles(): array
    {
        return [__DIR__.'/config/config.yaml'];
    }
}
