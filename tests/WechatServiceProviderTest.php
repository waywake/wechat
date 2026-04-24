<?php

namespace Wechat\Tests;

use Wechat\Work\Work;

class WechatServiceProviderTest extends TestCase
{
    public function test_it_merges_default_config(): void
    {
        $config = $this->app['config']->get('wx.work');

        $this->assertIsArray($config);
        $this->assertArrayHasKey('corp_id', $config);
        $this->assertArrayHasKey('agents', $config);
    }

    public function test_it_registers_work_service(): void
    {
        $this->assertTrue($this->app->bound('wx.work'));
        $this->assertInstanceOf(Work::class, $this->app->make('wx.work'));
    }
}
