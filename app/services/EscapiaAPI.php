<?php

use Designwerk\Stability\CircuitBreaker;
use Designwerk\Common\AlertException;
use Carbon\Carbon;

class EscapiaAPI
{
    const GET_ALL_PROPERTIES_ACTION = 'UnitSearch';
    const GET_PROPERTY_ACTION = 'UnitDescriptiveInfo';
    const GET_PROPERTY_AVAILABILITY_ACTION = 'UnitCalendarAvail';

    protected $client;

    protected $wsdl;
    protected $user;
    protected $pass;


    public function __construct()
    {
        $this->wsdl = Config::get('escapia.soap.wsdl');
        $this->user = Config::get('escapia.soap.user');
        $this->pass = Config::get('escapia.soap.pass');

        $this->client = new SoapClient(null, array(
            'location' => $this->wsdl,
            'uri'      => $this->wsdl,
            'trace'    => 1,
        ));
    }

    public function getClient()
    {
        return $this->client;
    }

    public function getAllProperties()
    {
        echo 'Fetching all properties...';
        echo PHP_EOL;

        $requestPayload = self::generateGetAllPropertiesWsdlRequest($this->user, $this->pass);
        $propertiesResponse = $this->client->__doRequest($requestPayload, $this->wsdl, self::GET_ALL_PROPERTIES_ACTION, 1);
        $xml = $propertiesResponse;
        $xml = preg_replace("/(<\/?)(\w+):([^>]*>)/", '$1$2$3', $xml);
        $xml = simplexml_load_string($xml);
        $json = json_encode($xml);
        $response = json_decode($json, true);
        $propertiesArray = $response['sBody']['EVRN_UnitSearchRS']['Units']['Unit'];
        $properties = [];

        // $property = $propertiesArray[0];
        // $propertyId = $property['@attributes']['UnitCode'];
        //     $properties[] = $this->getProperty($propertyId);

        //loop through properties
        foreach ($propertiesArray as $property) {
            $propertyId = $property['@attributes']['UnitCode'];
            $properties[] = $this->getProperty($propertyId);
        }

        echo 'Fetched all properties...';
        echo PHP_EOL;
        return $properties;
    }

    public function getProperty($propertyId)
    {
        echo 'Fetching property with id: ' . $propertyId;
        echo PHP_EOL;

        $requestPayload = self::generateGetPropertyWsdlRequest($this->user, $this->pass, $propertyId);
        $propertiesResponse = $this->client->__doRequest($requestPayload, $this->wsdl, self::GET_PROPERTY_ACTION, 1);

        $xml = $propertiesResponse;
        $xml = preg_replace("/(<\/?)(\w+):([^>]*>)/", '$1$2$3', $xml);
        $xml = simplexml_load_string($xml);
        $json = json_encode($xml);
        $response = json_decode($json, true);

        //parse name
        $name = substr($propertiesResponse, strpos($propertiesResponse, 'UnitShortName="') + 15);
        $name = substr($name, 0, strpos($name, '"'));

        $property = $response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['UnitInfo'];
        $property['code'] = $propertyId;
        $property['id'] = $response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['@attributes']['InternalUnitCode'];
        $property['name'] = $name;

        if (isset($response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['@attributes']['PropertyURL'])) {
            $property['url'] = $response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['@attributes']['PropertyURL'];
        }

        //get images
        $propertyImages = [];

        if(array_keys($property['Descriptions']['MultimediaDescriptions']['MultimediaDescription'][0]['ImageItems']['ImageItem'])[0] === 0) {
            //means its an array of images
            foreach ($property['Descriptions']['MultimediaDescriptions']['MultimediaDescription'][0]['ImageItems']['ImageItem'] as $index => $images) {
                $imageLoop = $images['ImageFormat'];

                $imageProp = [];
                //add type
                $imageProp['number'] = $index;
                $imageProp['type'] = $images['@attributes']['Category'] === 'FloorPlan' ? 'Floorplan' : 'Exterior';

                foreach ($imageLoop as $image) {
                    if($image['@attributes']['DimensionCategory'] === 'Standard') {
                        $thumbnail = [];
                        $thumbnail['number'] = $image['@attributes']['UnitOfMeasureCode'];
                        $thumbnail['name'] = $image['@attributes']['Title'];
                        $thumbnail['fileName'] = $image['@attributes']['FileName'];
                        $thumbnail['url'] = $image['URL'];

                        $imageProp['thumbnail'] = $thumbnail;
                    }

                    if($imageProp['type'] === 'Floorplan') {
                        if($image['@attributes']['DimensionCategory'] === 'Original') {
                            $large = [];
                            $large['number'] = $image['@attributes']['UnitOfMeasureCode'];
                            $large['name'] = $image['@attributes']['Title'];
                            $large['fileName'] = $image['@attributes']['FileName'];
                            $large['url'] = $image['URL'];
                            $large['width'] = $image['@attributes']['Width'];
                            $large['height'] = $image['@attributes']['Height'];

                            $imageProp['large'] = $large;
                        }
                    } else {
                        if($image['@attributes']['DimensionCategory'] === 'Original') {
                            $large = [];
                            $large['number'] = $image['@attributes']['UnitOfMeasureCode'];
                            $large['name'] = $image['@attributes']['Title'];
                            $large['fileName'] = $image['@attributes']['FileName'];
                            $large['url'] = $image['URL'];
                            $large['width'] = $image['@attributes']['Width'];
                            $large['height'] = $image['@attributes']['Height'];

                            $imageProp['large'] = $large;
                        }
                    }
                }
                $propertyImages[] = $imageProp;
            }
        } else {
            $images = $property['Descriptions']['MultimediaDescriptions']['MultimediaDescription'][0]['ImageItems']['ImageItem'];
            $imageLoop = $images['ImageFormat'];

            $imageProp = [];
            //add type
            $imageProp['type'] = $images['@attributes']['Category'] === 'FloorPlan' ? 'Floorplan' : 'Exterior';

            foreach ($imageLoop as $image) {
                if($image['@attributes']['DimensionCategory'] === 'Standard') {
                    $thumbnail = [];
                    $thumbnail['number'] = $image['@attributes']['UnitOfMeasureCode'];
                    $thumbnail['name'] = $image['@attributes']['Title'];
                    $thumbnail['fileName'] = $image['@attributes']['FileName'];
                    $thumbnail['url'] = $image['URL'];

                    $imageProp['thumbnail'] = $thumbnail;
                }

                if($imageProp['type'] === 'Floorplan') {
                    if($image['@attributes']['DimensionCategory'] === 'Original') {
                        $large = [];
                        $large['number'] = $image['@attributes']['UnitOfMeasureCode'];
                        $large['name'] = $image['@attributes']['Title'];
                        $large['fileName'] = $image['@attributes']['FileName'];
                        $large['url'] = $image['URL'];
                        $large['width'] = $image['@attributes']['Width'];
                        $large['height'] = $image['@attributes']['Height'];

                        $imageProp['large'] = $large;
                    }
                } else {
                    if($image['@attributes']['DimensionCategory'] === 'Original') {
                        $large = [];
                        $large['number'] = $image['@attributes']['UnitOfMeasureCode'];
                        $large['name'] = $image['@attributes']['Title'];
                        $large['fileName'] = $image['@attributes']['FileName'];
                        $large['url'] = $image['URL'];
                        $large['width'] = $image['@attributes']['Width'];
                        $large['height'] = $image['@attributes']['Height'];

                        $imageProp['large'] = $large;
                    }
                }
            }
            $propertyImages[] = $imageProp;
        }

        $property['images'] = $propertyImages;

        //get the position
        $position = $property['Position'];
        $property['position'] = array(
            'lat'   =>  $position['@attributes']['Latitude'],
            'lng'   =>  $position['@attributes']['Longitude']
        );

        //get amenities
        $propAmenities = array();

        if(isset($property['Services']['Service'])) {
            $services = $property['Services']['Service'];

            foreach ($services as $service) {
                if(isset($service['@attributes']) && strtolower(($service['@attributes']['CodeDetail']) === strtolower('AMENITY') || strtolower($service['@attributes']['CodeDetail']) === strtolower('GENERAL'))) {
                    $propAmenities[] = ucwords($service['DescriptiveText']);
                }
            }
        }

        $property['amenities'] = $propAmenities;

        //get the position
        $property['position'] = array(
            'lat'   =>  $position['@attributes']['Latitude'],
            'lng'   =>  $position['@attributes']['Longitude']
        );

        //get reviews
        $propertyReviews = [];
        if(isset($response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['UnitReviews'])) {
            //check if reviews available
            if (isset($response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['UnitReviews']['UnitReview'])) {
                if(array_keys($response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['UnitReviews']['UnitReview'])[0] !== 0) {
                    //just 1 review
                    $review = $response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['UnitReviews']['UnitReview'];
                    
                    $reviewModel = array();
                    $reviewModel['title'] = $review['@attributes']['Title'];
                    $reviewModel['reviewData'] = str_replace('T', ' ', $review['@attributes']['ReviewedDate']);

                    $reviewName = "Anonymous";
                    if(isset($review['@attributes']['ReviewerName'])) {
                        $reviewName = $review['@attributes']['ReviewerName'];
                    }

                    $reviewModel['reviewerName'] = $reviewName;
                    $reviewModel['checkInDate'] = $review['@attributes']['CheckIn'];
                    $reviewModel['review'] = $review['ReviewComment']['@attributes']['Comment'];
                    $reviewModel['id'] = $review['@attributes']['ReviewerID'];

                    foreach ($review['ReviewScore'] as $reviewRating) {
                        if($reviewRating['@attributes']['CategoryName'] === 'Overall satisfaction') {
                            $reviewModel['rating'] = (float) $reviewRating['@attributes']['Score'];
                        }
                    }

                    $propertyReviews[] = $reviewModel;
                } else {
                    //more than 1
                    foreach ($response['sBody']['EVRN_UnitDescriptiveInfoRS']['UnitDescriptiveContents']['UnitDescriptiveContent']['UnitReviews']['UnitReview'] as $review) {
                        $reviewModel = array();
                        $reviewModel['title'] = $review['@attributes']['Title'];
                        $reviewModel['reviewData'] = str_replace('T', ' ', $review['@attributes']['ReviewedDate']);

                        $reviewName = "Anonymous";
                        if(isset($review['@attributes']['ReviewerName'])) {
                            $reviewName = $review['@attributes']['ReviewerName'];
                        }

                        $reviewModel['reviewerName'] = $reviewName;
                        $reviewModel['checkInDate'] = $review['@attributes']['CheckIn'];
                        $reviewModel['review'] = $review['ReviewComment']['@attributes']['Comment'];
                        $reviewModel['id'] = $review['@attributes']['ReviewerID'];

                        foreach ($review['ReviewScore'] as $reviewRating) {
                            if($reviewRating['@attributes']['CategoryName'] === 'Overall satisfaction') {
                                $reviewModel['rating'] = (float) $reviewRating['@attributes']['Score'];
                            }
                        }

                        $propertyReviews[] = $reviewModel;
                    }
                }
            }
        }
        $property['reviews'] = $propertyReviews;

        //get calendar availability
        $startDate = Carbon::now();
        $endDate = $startDate->copy()->addYears(2);

        $getAvailabilityRequestPayload = self::generateGetPropertyAvailabiltyWsdlRequest($this->user, $this->pass, $propertyId, $startDate->format('Y-m-d'), $endDate->format('Y-m-d'));
        $availabilityResponse = $this->client->__doRequest($getAvailabilityRequestPayload, $this->wsdl, self::GET_PROPERTY_AVAILABILITY_ACTION, 1);

        $xml = $availabilityResponse;
        $xml = preg_replace("/(<\/?)(\w+):([^>]*>)/", '$1$2$3', $xml);
        $xml = simplexml_load_string($xml);
        $json = json_encode($xml);
        $response = json_decode($json, true);

        $availabilityString = $response['sBody']['EVRN_UnitCalendarAvailRS']['UnitCalendarAvailSegments']['UnitCalendarAvailSegment']['DailyAvailability'];
        $availabilityLetters = str_split($availabilityString);

        $tmp = array_count_values($availabilityLetters);
        if (count(array_keys($tmp, "U")) > 0 && $tmp['U'] >= (count($availabilityLetters) - 1)) {
            //unavailable for 2 years
            $availabilityValue = array(
                'start' =>  $startDate->format('Y-m-d'),
                'end' =>  $endDate->format('Y-m-d'),
                'value' =>  'U'
            );

            $availabilityValues[] = $availabilityValue;
        } else {
            $availabilityValues = [];
            foreach ($availabilityLetters as $availabilityLetter) {
                $nextDay = $startDate->copy()->addDays(1);
                $availabilityValue = array(
                    'start' =>  $startDate->format('Y-m-d'),
                    'end' =>  $nextDay->format('Y-m-d'),
                    'value' =>  $availabilityLetter
                );

                $availabilityValues[] = $availabilityValue;
                $startDate = $startDate->addDays(1);
            }
        }

        $property['availability'] = $availabilityValues;

        echo 'Finished fetching property with id: ' . $propertyId;
        echo PHP_EOL;

        return $property;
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

    public static function generateGetAllPropertiesWsdlRequest($username, $password)
    {
        return '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns="http://www.escapia.com/EVRN/2007/02">
            <soapenv:Header/>
            <soapenv:Body>
                <ns:EVRN_UnitSearchRQ EchoToken="req"  Target="Production" Version="1.0" SortOrder="P" MaxResponses="300" PictureSize="Standard">
                    <!--Optional:-->
                    <ns:POS>
                        <ns:Source>
                            <ns:RequestorID ID="' . $username . '" MessagePassword="' . $password . '"/>
                        </ns:Source>
                    </ns:POS>
                    <!--Optional:-->
                    <ns:Criteria AvailableOnlyIndicator="false">
                        <!--Zero or more repetitions:-->
                        <ns:Criterion>
                            <ns:Address></ns:Address>
                            <ns:UnitRef PropertyManagerCode="2525"/>
                            <ns:UnitStayCandidate>
                                <ns:RoomCounts>
                                    <ns:RoomCount />
                                </ns:RoomCounts>
                                <ns:GuestCounts>
                                </ns:GuestCounts>
                            </ns:UnitStayCandidate>
                        </ns:Criterion>
                    </ns:Criteria>
                </ns:EVRN_UnitSearchRQ>
            </soapenv:Body>
        </soapenv:Envelope>';
    }

    public static function generateGetPropertyWsdlRequest($username, $password, $propertyId)
    {
        return '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns="http://www.escapia.com/EVRN/2007/02">
            <soapenv:Header/>
            <soapenv:Body>
                <ns:EVRN_UnitDescriptiveInfoRQ Target="Production" Version="1.0" SummaryOnly="false">
                    <!--Optional:-->
                    <ns:POS>
                        <!--Zero or more repetitions:-->
                        <ns:Source>
                            <!--Optional:-->
                            <ns:RequestorID ID="' . $username . '" MessagePassword="' . $password . '"/>
                        </ns:Source>
                    </ns:POS>
                    <!--Optional:-->
                    <ns:UnitDescriptiveInfos>
                        <!--Zero or more repetitions:-->
                        <ns:UnitDescriptiveInfo UnitCode="' . $propertyId . '" >
                            <!--Optional:-->
                            <ns:UnitInfo SendData="true"/>
                            <!--Optional:-->
                            <ns:Policies SendPolicies="false"/>
                            <!--Optional:-->
                            <ns:UnitReviews SendReviews="true"/>
                            <!--Optional:-->
                            <ns:Promotions SendPromotions="false"/>
                        </ns:UnitDescriptiveInfo>
                    </ns:UnitDescriptiveInfos>
                </ns:EVRN_UnitDescriptiveInfoRQ>
            </soapenv:Body>
        </soapenv:Envelope>';
    }

    public static function generateGetPropertyAvailabiltyWsdlRequest($username, $password, $propertyId, $startDate, $endDate)
    {
        return '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns="http://www.escapia.com/EVRN/2007/02">
            <soapenv:Header/>
            <soapenv:Body xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema">
                <EVRN_UnitCalendarAvailRQ xmlns="http://www.escapia.com/EVRN/2007/02" EchoToken="Blah" Version="1.0">
                    <POS>
                        <Source>
                            <ns:RequestorID ID="' . $username . '" MessagePassword="' . $password . '"/>
                        </Source>
                    </POS>
                    <UnitRef UnitCode="' . $propertyId . '"/>
                    <CalendarDateRange End="' . $endDate . '" Start="' . $startDate . '"/>
                    <ShowHolds>true</ShowHolds>
                </EVRN_UnitCalendarAvailRQ>
                </soapenv:Body>
        </soapenv:Envelope>';
    }
}
