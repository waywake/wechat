<?php

namespace Wechat\Tests;

use Wechat\Work\Message\TextCardMessage;
use Wechat\Work\Message\TextFileMessage;
use Wechat\Work\Message\TextImageMessage;
use Wechat\Work\Message\TextMessage;

class MessageTest extends TestCase
{
    public function test_text_message_serializes_to_wechat_payload(): void
    {
        $payload = (new TextMessage('hello'))->toUser(['u1', 'u2'])->toArray();

        $this->assertSame('text', $payload['msgtype']);
        $this->assertSame('u1|u2', $payload['touser']);
        $this->assertSame('hello', $payload['text']['content']);
        $this->assertSame(0, $payload['safe']);
    }

    public function test_text_card_message_serializes_to_wechat_payload(): void
    {
        $payload = (new TextCardMessage())
            ->title('title')
            ->desc('description')
            ->button('open')
            ->url('https://example.com')
            ->toTag(['tag1', 'tag2'])
            ->toArray();

        $this->assertSame('textcard', $payload['msgtype']);
        $this->assertSame('tag1|tag2', $payload['totag']);
        $this->assertSame('title', $payload['textcard']['title']);
        $this->assertSame('description', $payload['textcard']['description']);
        $this->assertSame('open', $payload['textcard']['btntxt']);
        $this->assertSame('https://example.com', $payload['textcard']['url']);
    }

    public function test_media_messages_serialize_to_wechat_payload(): void
    {
        $this->assertSame('media-id', (new TextImageMessage('media-id'))->toArray()['image']['media_id']);
        $this->assertSame('file-id', (new TextFileMessage('file-id'))->toArray()['file']['media_id']);
    }
}
