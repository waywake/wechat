<?php

namespace Wechat\Tests;

use Wechat\Work\Work;

class WorkRequestTest extends TestCase
{
    public function test_it_builds_get_request_with_cached_access_token(): void
    {
        $work = $this->makeWork();

        $request = $work->transformForGetRequest('user/get', [
            'userid' => 'zhangsan',
        ]);

        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('user/get', $request->getUri()->getPath());
        parse_str($request->getUri()->getQuery(), $query);
        $this->assertSame('zhangsan', $query['userid']);
        $this->assertSame('cached-token', $query['access_token']);
    }

    public function test_it_builds_json_post_request_with_cached_access_token(): void
    {
        $work = $this->makeWork();

        $request = $work->transformForJsonRequest('message/send', [
            'touser' => 'lisi',
            'text' => ['content' => '测试消息'],
        ]);

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('message/send', $request->getUri()->getPath());
        parse_str($request->getUri()->getQuery(), $query);
        $this->assertSame('cached-token', $query['access_token']);
        $this->assertSame(
            ['touser' => 'lisi', 'text' => ['content' => '测试消息']],
            json_decode((string) $request->getBody(), true)
        );
    }

    private function makeWork(): Work
    {
        return new class([
            'corp_id' => 'corp-id',
            'agents' => [
                'default' => [
                    'id' => '100001',
                    'secret' => 'agent-secret',
                ],
            ],
        ]) extends Work {
            protected function getAccessToken()
            {
                return 'cached-token';
            }
        };
    }
}
