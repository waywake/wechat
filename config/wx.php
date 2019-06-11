<?php
return [
    /**
     * 企业微信的配置
     */
    'work' => [
        //企业ID
        'corp_id' => env('WECHAT_WORK_CORP_ID', 'ww9ed271946b8fc4a4'),
        //企业内各个应用的 secrets
        'agents' => [
            'default' => [
                'id' => env('WECHAT_WORK_AGENT_ID'),
                'secret' => env('WECHAT_WORK_AGENT_SECRET'),
            ],
            'notify' => [
                'id' => '1000015',
                'secret' => env('WECHAT_WORK_NOTIFY_SECRET'),
            ],
            'miniprogram' => [
                'id' => '1000023',
                'secret' => env('WECHAT_WORK_MINI_PROGRAM_SECRET'),
            ],
//            'contact' => [
//                'id' => '',
//                'secret' => '',
//            ],
//            'external_contact' => [
//                'id' => '',
//                'secret' => '',
//            ],
//            'miniprogram' => env('WECHAT_WORK_SECRET_MINIPROGRAM'),
//            'contact' => env('WECHAT_WORK_SECRET_CONTACT'),
//            'external_contact' => env('WECHAT_WORK_SECRET_EXTERNAL_CONTACT'),
        ],
    ]
];