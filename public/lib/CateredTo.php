<?php

class CateredTo
{
    protected $wsdl = 'https://secure.instantsoftwareonline.com/StayUSA/ChannelPartners/wsWeblinkPlusAPI.asmx?wsdl';
    protected $user = 'P1472';
    protected $pass = 'P1472E1W3SS';
    protected $api;
    protected $debug = false;
    protected $cache = array();


    public function __construct()
    {
        $this->api = new SoapClient($this->wsdl);
    }


    public function __call($name, $arguments)
    {
        $params = isset($arguments[0]) ? $arguments[0] : array();
        if ($this->debug) {
            $this->log("<pre>API Call: $name\n" . print_r($params, true) . "\n");
        }

        $params['strUserId'] = $this->user;
        $params['strPassword'] = $this->pass;

        $response = $this->api->$name($params);
        if ($this->debug) {
            $this->log("Response:\n" . print_r($response, true) . "\n");
        }

        return $response;
    }


    public function __get($name)
    {
        if (isset($this->cache[$name])) {
            return $this->cache[$name];
        }

        $method = 'fetch' . ucfirst($name);
        if (method_exists($this, $method)) {
            return $this->cache[$name] = call_user_func(array($this, $method));
        }

        throw new Exception("Field [$name] doesn't exist.");
    }


    public function debug($bool)
    {
        $this->debug = (bool) $bool;
    }


    protected function log($msg) {
        echo $msg;
    }


    protected function fetchCustomerInfo()
    {
        $res = $this->getCustomerList();
        return $res->getCustomerListResult->clsCustomerInfo;
    }


    protected function fetchStartupInfo()
    {
        $res = $this->getStartupInfo(array(
            'strCOID' => $this->customerInfo->strCoId,
        ));
        return $res->getStartupInfoResult;
    }


    protected function fetchConnectionStatus()
    {
        $res = $this->getSocketConnectionStatus(array(
            'strCOID' => $this->customerInfo->strCoId,
        ));
        return $res->getSocketConnectionStatusResult;
    }


    protected function fetchProperties()
    {
        $res = $this->getPropertyIndexes(array(
            'strCOID' => $this->customerInfo->strCoId,
            'strSortBy' => 'name',
        ));
        return $res->getPropertyIndexesResult->clsPropIndex;
    }


    public function propertyDesc(array $properties)
    {
        $ids = $sep = '';
        foreach ($properties as $p) {
            $ids .= $sep . $p->strId;
            $sep = ',';
        }
        $res = $this->getPropertyDesc(array(
            'strCOID' => $this->customerInfo->strCoId,
            'strPropID' => $ids,
            'strPropId' => $ids,
            'blnSendNonAvail' => true,
        ));
        return $res->getPropertyDescResult->clsProperty;
    }
}
