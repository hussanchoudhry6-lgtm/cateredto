<?php

return array(

    /**
     * The connection info for ISILink / HomeAway SOAP API
     */
    'soap' => array(
        'namespace' => 'http://www.instantsoftware.com/SecureWeblinkPlusAPI',
        'wsdl' => 'https://secure.instantsoftwareonline.com/StayUSA/ChannelPartners/wsWeblinkPlusAPI.asmx?wsdl',
        'user' => 'P1472',
        'pass' => 'P1472E1W3SS',

        // Company ID (CateredTo)
        'coid' => '0271',
    ),

    /**
     * HAT Credentials for payment API
     */
    'payment' => array(
        'url'       => 'https://payments.homeaway.com/tokens',
        'client_id' => 'ae93c1de-5bdc-4400-9a0b-9df2ad8aa784',
        'api_key'   => '8f644770c4f24db283169606d6fc68f6',
    ),

);
