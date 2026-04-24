<?php

namespace Wechat\Work;

class ExternalContact extends Base
{
    public function list($uid)
    {
        $request = $this->transformForGetRequest('crm/get_external_contact_list', [
            'userid' => $uid,
        ]);

        return $this->request($request);
    }

    public function detail($uid)
    {
        $request = $this->transformForGetRequest('crm/get_external_contact', [
            'external_userid' => $uid,
        ]);

        return $this->request($request);
    }
}
