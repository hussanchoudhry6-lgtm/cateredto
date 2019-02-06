<?php

use Designwerk\Common\AlertException;
use Designwerk\Common\ValidationException;

class PaymentAPI
{
    /**
     *
     * @const int TIMEOUT
     */
    const TIMEOUT = 100;

    /**
     *
     * @var string
     */
    protected $url;

    /**
     *
     * @var string
     */
    protected $clientId;

    /**
     *
     * @var string
     */
    protected $apiKey;


    /**
     *
     */
    public function __construct()
    {
        $this->url = Config::get('homeaway.payment.url');
        $this->clientId = Config::get('homeaway.payment.client_id');
        $this->apiKey = Config::get('homeaway.payment.api_key');
    }

    /**
     * Create a payment token from a card number
     *
     * @param string $card The card number
     * @return array Associative array of payment properties
     */
    public function tokenize($card)
    {
        $data = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $data .= "<tokenForm><tokenType>CC</tokenType><value>$card</value></tokenForm>";

        $time = (time() + 900) * 1000;
        $url = $this->url . '?' . http_build_query(array(
            'time'     => $time,
            'digest'   => hash('sha256', $time . $this->apiKey),
            'clientId' => $this->clientId,
        ));

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Length: ' . strlen($data),
            'Accept: application/xml',
            'Content-Type: application/xml',
        ));

        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, self::TIMEOUT);
        curl_setopt($ch, CURLOPT_TIMEOUT, self::TIMEOUT);
        curl_setopt($ch, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);

        $response = curl_exec($ch);
        $errno = curl_errno($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($errno) {
            throw new AlertException($error);
        }

        return $this->getPaymentFields($response);
    }

    /**
     * Return the useful fields from the reponse XML, ready to build a payment     *
     *
     *  <?xml version="1.0" encoding="UTF-8" standalone="yes"?>
     *  <token id="8702a49d-f125-46f3-b85c-666731466bfe">
     *      <cardType>VISA</cardType>
     *      <createDateUtc>2014-06-18T10:52:53.564Z</createDateUtc>
     *      <digest>A0BtyWq3D5HudCm4CfmDGmWRZ8oDk87nWCkiVuzbWoE=</digest>
     *      <hapiUser id="b8c5fb5c-c08e-4898-a4ea-a48d74013e11" href="/users/b8c5fb5c-c08e-4898-a4ea-a48d74013e11"/>
     *      <maskedValue>************1111</maskedValue>
     *      <tokenType>CC</tokenType>
     *  </token>
     *
     * @param string $xml
     * @return array Associative array of payment properties
     */
    protected function getPaymentFields($xml)
    {
        $elem = new SimpleXMLElement($xml);

        return array(
            'strToken'    => (string) $elem->attributes()->id,
            'strCCType'   => (string) $elem->cardType[0],
            'maskedValue' => (string) $elem->maskedValue[0],
        );
    }
}
