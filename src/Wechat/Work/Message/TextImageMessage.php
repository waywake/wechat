<?php

namespace Wechat\Work\Message;

use Wechat\Work\Message\MessageInterface;

class TextImageMessage extends MessageInterface
{

    public function __construct($content)
    {
        $this->type = self::TYPE_IMAGE;
        $this->attr['media_id'] = $content;
    }

}