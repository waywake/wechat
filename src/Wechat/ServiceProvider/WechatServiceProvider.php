<?php

namespace Wechat\ServiceProvider;

use Illuminate\Support\ServiceProvider;
use Wechat\Work\Work;

class WechatServiceProvider extends ServiceProvider
{

    public function boot()
    {
    }

    protected function setupConfig()
    {
        $source = realpath(dirname(__DIR__) . '/../../config/wx.php');

        if (method_exists($this->app, 'configure')) {
            $this->app->configure('wx');
        }

        if ($this->app->runningInConsole() && function_exists('config_path')) {
            $this->publishes([$source => config_path('wx.php')], 'wx');
        }

        $this->mergeConfigFrom($source, 'wx');
    }

    public function register()
    {
        $this->setupConfig();

        $this->app->singleton('wx.work', function ($app) {
            return new Work($app['config']->get('wx.work'));
        });

//        if (isset($config['work'])) {
//
//            foreach ($config['work']['secrets'] as $key => $item) {
//                $this->app->singleton('wx.work.' . $key, function () use ($key) {
//                    $class = ucwords($key);
//                    return new $class;
//                });
//            }
//
//        }

    }
}
