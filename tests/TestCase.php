<?php

namespace Wechat\Tests;

use Illuminate\Cache\CacheServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Wechat\ServiceProvider\WechatServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            CacheServiceProvider::class,
            WechatServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('cache.default', 'array');
        $app['config']->set('cache.stores.array', [
            'driver' => 'array',
            'serialize' => false,
        ]);
    }
}
