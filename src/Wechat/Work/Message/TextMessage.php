<?php

namespace Wechat\Work\Message;

use Wechat\Work\Message\MessageInterface;

class TextMessage extends MessageInterface
{

    public function __construct($content)
    {
        $this->type = self::TYPE_TEXT;
        $this->attr['content'] = $content;
    }

}