<?php

use Designwerk\Stability\CircuitBreaker;

class HomeAwayAPI
{
    const NAME = 'ISI Link';
    const CUSTOMER = 'Catered To';

    protected $wsdl = 'https://secure.instantsoftwareonline.com/StayUSA/ChannelPartners/wsWeblinkPlusAPI.asmx?wsdl';
    protected $user = 'P1472';
    protected $pass = 'P1472E1W3SS';
    protected $client;
    protected $cache = array();
    protected $strCOID;


    public function __construct()
    {
        $this->client = new SoapClient($this->wsdl);

        $response = $this->getCustomerList();
        $this->strCOID = $response->clsCustomerInfo->strCoId;
    }

    public function getClient()
    {
        return $this->client;
    }

    public function __call($name, $arguments=array())
    {
        $params = isset($arguments[0]) ? $arguments[0] : array();
        $this->log("<pre>API Call: $name\n" . print_r($params, true) . "\n");

        $params['strUserId'] = $this->user;
        $params['strPassword'] = $this->pass;
        $params['strCOID'] = $this->strCOID;

        $response = $this->makeCall($name, $params);
        $this->log("Response:\n" . print_r($response, true) . "\n");

        $result = $name . 'Result';
        return $response->$result;
    }

    protected function makeCall($name, $params, $requiresCustomerLink=false)
    {
        $serviceName = $requiresCustomerLink ? self::CUSTOMER : self::NAME;
        try {
            return $this->client->$name($params);
        }
        catch (SoapFault $ex) {
            CircuitBreaker::trigger($serviceName, $ex);
            $msg = preg_replace('/^Error: ', '', $ex->getMessage());
            throw new RuntimeException($msg, 102, $ex);
        }
        catch (Exception $Ex) {
            CircuitBreaker::trigger($serviceName, $ex);
            throw new $ex;
        }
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

    protected function log($msg) {
        Log::info($msg, array('context' => 'HomeAwayAPI'));
    }

    protected function fetchStartupInfo()
    {
        return $this->getStartupInfo();
    }

    protected function fetchConnectionStatus()
    {
        return $this->getSocketConnectionStatus();
    }

    public function describeProperties(array $properties)
    {
        $ids = $sep = '';
        foreach ($properties as $p) {
            $ids .= $sep . $p->strId;
            $sep = ',';
        }

        return $this->getPropertyDesc(array(
            'strPropId' => $ids,
            'blnSendNonAvail' => true,
        ));
    }

    public function getReservationQuery($booking)
    {
        if (!$this->isConnected()) {
            throw new RuntimeException('Service Unavailable.', 101);
        }

        $booking['strUserId'] = $this->user;
        $booking['strPassword'] = $this->pass;
        $booking['strCOID'] = $this->strCOID;

        $res = $this->makeCall('getReservationQuery', array(
            'objResQueryInfo' => $booking,
        ));
        return $res->getReservationQueryResult;
    }

    public function isConnected()
    {
        return $this->connectionStatus === 'ONLINE';
    }
}
