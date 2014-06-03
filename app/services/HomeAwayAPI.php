<?php

class HomeAwayAPI
{
    protected $wsdl = 'https://secure.instantsoftwareonline.com/StayUSA/ChannelPartners/wsWeblinkPlusAPI.asmx?wsdl';
    protected $user = 'P1472';
    protected $pass = 'P1472E1W3SS';
    protected $client;
    protected $debug = false;
    protected $cache = array();
    protected $strCOID;


    public function __construct()
    {
        $this->client = new SoapClient($this->wsdl);

        $response = $this->getCustomerList();
        $this->strCOID = $response->clsCustomerInfo->strCoId;
    }


    public function __call($name, $arguments)
    {
        $params = isset($arguments[0]) ? $arguments[0] : array();
        if ($this->debug) {
            $this->log("<pre>API Call: $name\n" . print_r($params, true) . "\n");
        }

        $params['strUserId'] = $this->user;
        $params['strPassword'] = $this->pass;
        $params['strCOID'] = $this->strCOID;

        $response = $this->client->$name($params);
        if ($this->debug) {
            $this->log("Response:\n" . print_r($response, true) . "\n");
        }

        $result = $name . 'Result';
        return $response->$result;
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


    protected function fetchStartupInfo()
    {
        $res = $this->getStartupInfo(array(
            'strCOID' => $this->strCOID,
        ));

        return $res->getStartupInfoResult;
    }


    protected function fetchConnectionStatus()
    {
        $res = $this->getSocketConnectionStatus(array(
            'strCOID' => $this->strCOID,
        ));

        return $res->getSocketConnectionStatusResult;
    }


    public function fetchPropertyIndexes()
    {
        $res = $this->getPropertyIndexes(array(
            'strCOID' => $this->strCOID,
            'strSortBy' => 'name',
        ));

        return $res->getPropertyIndexesResult->clsPropIndex;
    }


    public function describeProperties(array $properties)
    {
        $ids = $sep = '';
        foreach ($properties as $p) {
            $ids .= $sep . $p->strId;
            $sep = ',';
        }

        $res = $this->getPropertyDesc(array(
            'strCOID' => $this->strCOID,
            'strPropID' => $ids,
            'strPropId' => $ids,
            'blnSendNonAvail' => true,
        ));

        return $res->getPropertyDescResult->clsProperty;
    }
}
