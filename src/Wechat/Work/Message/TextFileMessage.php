<?php

namespace Wechat\Work\Message;

use Wechat\Work\Message\MessageInterface;

class TextFileMessage extends MessageInterface
{

    public function __construct($content)
    {
        $this->type = self::TYPE_FILE;
        $this->attr['media_id'] = $content;
    }

}