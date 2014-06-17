<?php

use Designwerk\Common\AlertException;

class PaymentAPI
{
    protected $url;
    protected $clientId;
    protected $apiKey;


    public function __construct()
    {
        $this->url = Config::get('homeaway.payment.url');
        $this->clientId = Config::get('homeaway.payment.client_id');
        $this->apiKey = Config::get('homeaway.payment.api_key');
    }

    public function tokenize($card)
    {
        if (!preg_match('/^\d+$/', $card)) {
            throw new AlertException('Please enter a valid card number.');
        }

        $data = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $data .= "<tokenForm><tokenType>CC</tokenType><value>$card</value></tokenForm>";

        $time = time() * 1000;
        $url = $this->url . '?' . http_build_query(array(
            'time'     => $time,
            'digest'   => hash('sha256', $time . $this->apiKey),
            'clientId' => $this->clientId,
        ));

        echo $url . "\n";
        echo $data . "\n";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($data)));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $response = curl_exec($ch);

        return $response;
    }
}
