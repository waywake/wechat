<?php

namespace Wechat\Work;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Uri;

class Base
{

    protected $client;

    protected $config;
    protected $agent;

    public function __construct($config)
    {
        $this->config = $config;
        $this->client = new Client([
            'base_uri' => 'https://qyapi.weixin.qq.com/cgi-bin/',
            'timeout' => '3',
        ]);
        $this->agent('default');
    }

    public function agent($key)
    {
        $this->agent = $key;
        return $this;
    }

    /**
     * 获取当前使用的agent
     * @return mixed
     */
    public function getAgentId()
    {
        return $this->getAgentConfig()['id'];
    }

    /**
     * POST 请求 ，传递的body为json格式
     * @param $uri
     * @param array|null $params
     * @return Request
     */
    public function transformForJsonRequest($uri, ?array $params = null)
    {
        $uri = new Uri($uri);
        $uri = Uri::withQueryValue($uri, 'access_token', $this->getAccessToken());
        if (!empty($params)) {
            $body = json_encode($params, JSON_UNESCAPED_UNICODE);
        } else {
            $body = null;
        }

        $request = new Request('POST', $uri, [], $body);
        return $request;
    }

    /**
     * GET 请求,不自动附加 access token，用于获取access token 接口
     * @param $uri
     * @param $params
     * @return Request
     */
    public function transformForAccessTokenRequest($uri, $params)
    {
        $uri = new Uri($uri);
        foreach ($params as $param) {
            $uri = Uri::withQueryValues($uri, $params);
        }

        $request = new Request('GET', $uri, []);
        return $request;
    }

    /**
     * GET 请求附带上 access token
     * @param $uri
     * @param $params
     * @return Request
     */
    public function transformForGetRequest($uri, $params)
    {
        $uri = new Uri($uri);
        $params['access_token'] = $this->getAccessToken();
        foreach ($params as $param) {
            $uri = Uri::withQueryValues($uri, $params);
        }

        $request = new Request('GET', $uri, []);
        return $request;
    }

    public function request($request)
    {
        $resp = $this->client->send($request);
        return json_decode($resp->getBody(), true);
    }

    protected function getAccessToken()
    {
        $config = $this->getAgentConfig();
        //通讯录的secret没有id
        if (!isset($config['id'])) {
            $key = 'wx:work:access_token:' . $config['key'];
        } else {
            $key = 'wx:work:access_token:' . $config['id'];
        }

        $cache = app('cache');
        $token = $cache->get($key);
        if ($token) {
            return $token;
        }

        $request = $this->transformForAccessTokenRequest('gettoken', [
            'corpid' => $config['corp_id'],
            'corpsecret' => $config['secret']
        ]);

        $body = $this->request($request);

        if ($body['errcode'] == 0) {
            $cache->put($key, $body['access_token'], $body['expires_in'] / 60);
            return $body['access_token'];
        } else {
            return null;
        }
    }

    protected function getAgentConfig()
    {
        if (isset($this->config['agents'][$this->agent])) {
            $config = array_merge($this->config['agents'][$this->agent], $this->config, ['key' => $this->agent]);
            unset($config['agents']);
            return $config;
        }
        return null;
    }


}
