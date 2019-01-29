<?php

namespace Wechat;

class AccessToken
{

    protected $token;

    public function __construct($app,string $token, $expiresIn)
    {
        $this->token = $token;
    }

    public function __toString()
    {
        return $this->token;
    }

}