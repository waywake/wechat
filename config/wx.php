<?php
return [
    /**
     * 企业微信的配置
     */
    'work' => [
        //企业ID
        'corp_id' => env('WECHAT_WORK_CORP_ID'),
        //企业内各个应用的 secrets
        'secrets' => [
            'miniprogram' => env('WECHAT_WORK_SECRET_MINIPROGRAM'),
            'contact' => env('WECHAT_WORK_SECRET_CONTACT'),
            'external_contact' => env('WECHAT_WORK_SECRET_EXTERNAL_CONTACT'),
        ],
    ]
];