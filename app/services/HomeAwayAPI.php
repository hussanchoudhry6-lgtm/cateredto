<?php

use Designwerk\Stability\CircuitBreaker;
use Designwerk\Common\AlertException;

class HomeAwayAPI
{
    const NAME = 'ISI Link';
    const CUSTOMER = 'Catered To';
    const TIMEOUT = 15;

    protected $client;
    protected $cache = array();

    protected $wsdl;
    protected $user;
    protected $pass;
    protected $strCOID;


    public function __construct()
    {
        $this->wsdl = Config::get('homeaway.soap.wsdl');
        $this->user = Config::get('homeaway.soap.user');
        $this->pass = Config::get('homeaway.soap.pass');
        $this->strCOID = Config::get('homeaway.soap.coid');

        ini_set("default_socket_timeout", self::TIMEOUT);
        $options = [
            'ssl' => [
                'crypto_method' => STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT
            ]
        ];
        $this->client = new SoapClient($this->wsdl, array(
            'connection_timeout' => self::TIMEOUT,
            'trace' => 1,
            'stream_context' => stream_context_create($options)
        ));
    }

    public function getClient()
    {
        return $this->client;
    }

    public function __call($name, $arguments=array())
    {
        $params = isset($arguments[0]) ? $arguments[0] : array();

        $params['strUserId'] = $this->user;
        $params['strPassword'] = $this->pass;
        $params['strCOID'] = $this->strCOID;

        $response = $this->makeCall($name, $params);

        $result = $name . 'Result';
        return $response->$result;
    }

    protected function makeCall($name, $params, $requiresCustomerLink=false)
    {
        try {
            $this->log("API Call: $name\n" . print_r($params, true) . "\n");
            $response = $this->client->$name($params);
            $this->log("XML:\n" . $this->client->__getLastRequest() . "\n");
            $this->log("Response:\n" . print_r($response, true) . "\n");
            return $response;
        }
        catch (SoapFault $ex) {
            $this->log("XML:\n" . $this->client->__getLastRequest() . "\n");
            $msg = preg_replace('/^Error:\s*/', '', $ex->getMessage());
            $this->log("Error:\n" . $msg);
            throw new AlertException($msg);
        }
        catch (Exception $ex) {
            Log::error($ex);
            throw new AlertException('Something went wrong.');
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

    public function getAllProperties()
    {
        $response = $this->getPropertyIndexes();
        $indexes = $response->clsPropIndex;
        return $this->describeProperties($indexes);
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
            throw new AlertException('Sorry, we are unable to place your booking at this time. Please send an inquiry instead.', 101);
        }

        $booking['strUserId'] = $this->user;
        $booking['strPassword'] = $this->pass;
        $booking['strCOID'] = $this->strCOID;

        $res = $this->makeCall('getReservationQuery', array(
            'objResQueryInfo' => $booking,
        ));
        return $res->getReservationQueryResult;
    }

    public function createBooking(Booking $booking, array $card)
    {
        if (!$this->isConnected()) {
            throw new AlertException('Sorry, we are unable to place your booking at this time. Please send an inquiry instead.', 101);
        }

        ////
        // SET AUTH HEADER
        $auth = array(
            'strUserID'   => $this->user,
            'strPassword' => $this->pass,
        );
        $header = new SoapHeader(Config::get('homeaway.soap.namespace'), 'clsPartnerAuthentication', $auth);
        $this->client->__setSoapHeaders($header);

        ////
        // BUILD CREDIT CARD DATA
        $card = array_only($card, array('strToken', 'strName', 'strCCType', 'intExpMonth', 'intExpYear'));
        $card['strEmail'] = $booking->strEmail;
        $card['objBillingAddress'] = array(
            'strAddress1'   => $booking->strAddress1,
            'strAddress2'   => $booking->strAddress2,
            'strCity'       => $booking->strCity,
            'strState'      => $booking->strState,
            'strProvince'   => $booking->strProvince,
            'strZip'        => $booking->strZIP,
            'strCountry'    => $booking->strCountry,
            'strHomePhone'  => $booking->strHPhone,
            'strWorkPhone'  => $booking->strWPhone,
        );

        ////
        // BUILD REQUEST
        $checkIn = DateTime::createFromFormat('m/d/Y', $booking->strCheckIn);
        if (!$checkIn) {
            throw new AlertException(print_r(DateTime::getLastErrors(), true));
        }

        return $this->makeCall('createBooking', array(
            'objBookingRequest' => array(
                'strCOID'       => $this->strCOID,
                'dtCheckIn'     => $checkIn->format('Y-m-d'),
                'intNights'     => $booking->intNights,
                'strProperty'   => $booking->strProperty,
                'intAdults'     => $booking->intAdults,
                'intChildren'   => $booking->intChildren,
                'dblCCAmount'   => $booking->dblDues,
                'blnAcceptCSA'  => false,
                'dblForcedRent' => 0,
                'blnCleaning'   => false,

                'strPromotionCode'      => $booking->strPromotionCode,
                'objCreditCardDetails'  => $card,

                'objGuestDetails'       => array(
                    'strFirstName'      => $booking->strFName,
                    'strMiddleInitial'  => '',
                    'strLastName'       => $booking->strLName,
                    'strEmail'          => $booking->strEmail,
                    'objAddress'        => array(
                        'strAddress1'   => $booking->strAddress1,
                        'strAddress2'   => $booking->strAddress2,
                        'strCity'       => $booking->strCity,
                        'strState'      => $booking->strState,
                        'strProvince'   => $booking->strProvince,
                        'strZip'        => $booking->strZIP,
                        'strCountry'    => $booking->strCountry,
                        'strHomePhone'  => $booking->strHPhone,
                        'strWorkPhone'  => $booking->strWPhone,
                    ),
                ),
            ),
        ));
    }

    public function getChangeLog($args)
    {
        $args['strCoId'] = $this->strCOID;
        $args['strChangeLogOption'] = 'ALL';
        if (empty($args['intMinutes'])) {
            $args['intMinutes'] = 60;
        }

        return $this->getChangeLogInfo($args);
    }

    public function isConnected()
    {
        return $this->connectionStatus === 'ONLINE';
    }
}
