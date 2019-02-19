<?php

namespace Wechat\Work;
;

class Work extends Base
{
    public function __construct($config)
    {
        parent::__construct($config);
    }

    public function message()
    {
        return new Message($this);
    }

}