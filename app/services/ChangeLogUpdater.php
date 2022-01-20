<?php

class ChangeLogUpdater
{
    public function refreshAllProperties()
    {
        //change this to work with escapia
        $properties = Escapia::getAllProperties();
        foreach ($properties as $prop) {
            echo $prop['id'];echo PHP_EOL;
            $this->updateProperty($prop);
        }
    }

    public function refreshProperty($strPropId)
    {
        // $response = HA::getPropertyDesc(array(
        //     'strPropId' => $strPropId,
        //     'blnSendNonAvail' => true,
        // ));

        // print_r($response);
        // die();

        // $this->updateProperty($response->clsProperty);
    }

    protected function updateProperty(array $prop)
    {
        echo 'Processing property with id: ' . $prop['id'];
        echo PHP_EOL;
        //do all escapia logic here
        $propId = $prop['id'];

        //flatten property data so can be used for CREATE and UPDATE
        // 'id'    =>  substr($propId, 0, -1) . '2',
        $address = $prop['Address']['AddressLine'];
        if(is_array($address)) {
            $address = join(", ",$address);
        }

        $propData = array(
            'id'    =>  $propId,
            'code'    =>  $prop['code'],
            'name'  =>  $prop['name'],
            'address_line_1'  =>  $prop['name'],
            'address_line_2'  =>  $address,
            'city'  =>  $prop['Address']['CityName'],
            'state'  =>  $prop['Address']['StateProv'],
            'location'  =>  '',
            'country'  =>  $prop['Address']['CountryName'],
            'zip'  =>  $prop['Address']['PostalCode'],
            'phone'  =>  '',
            'turn_day'  =>  'Any',
            'unit_type'  =>  '',
            'complex'  =>  '',
            'type'  =>  $prop['CategoryCodes']['UnitCategory']['@attributes']['CodeDetail'],
            'occu'  =>  $prop['@attributes']['MaxOccupancy'],
            'rate'  =>  0,
            'property_headline'  =>  $prop['UnitName'],
            'map_ref'  =>  '',
            'external_marketing_url'  =>  '',
            'lat'  =>  $prop['position']['lat'],
            'lng'  =>  $prop['position']['lng']
        );

        //if slug provided, use, if not construct from name
        if (!isset($prop['url'])) {
            $url = str_replace(' ', '-', $prop['name']);
            $propData['slug'] = preg_replace('/\W+/', '', strtolower($url));
        } else {
            $propData['slug'] = str_replace('https://cateredto.com/#!/', '', $prop['url']);
        }

        //get description
        foreach ($prop['Descriptions']['MultimediaDescriptions']['MultimediaDescription'] as $description) {
            if(isset($description['TextItems']['TextItem'])) {
                foreach ($description['TextItems']['TextItem'] as $descriptionItem) {
                    if($descriptionItem['@attributes']['Title'] === 'Long Description') {
                        $propData['description'] = $descriptionItem['Description'];
                        $propData['description_plain_text'] = $descriptionItem['Description'];
                    }
                }
            }
        }

        //get room info
        foreach ($prop['CategoryCodes']['RoomInfo'] as $roomInfo) {
            if($roomInfo['@attributes']['CodeDetail'] === 'Bedrooms') {
                $propData['beds'] = $roomInfo['@attributes']['Quantity'];
            }

            if($roomInfo['@attributes']['CodeDetail'] === 'Bathrooms') {
                $propData['baths'] = $roomInfo['@attributes']['Quantity'];
            }
        }

        foreach ($prop['CategoryCodes']['CustomCategoryGroup'] as $customCategories) {
            if($customCategories['@attributes']['Name'] === 'Area') {
                $propData['area'] = $customCategories['CustomCategory']['@attributes']['CodeDetail'];
            }
        }

        $propModel = Property::where('strPropId', $propData['id'])->first();
        if (!$propModel) {
            echo 'Adding property with id: ' . $prop['id'];
            echo PHP_EOL;
            //need to create new property here
            $propModel = new Property;

            

            echo 'Added property with id: ' . $prop['id'];
            echo PHP_EOL;
        } else {
            //update the property
            echo 'Updating property with id: ' . $prop['id'];
            echo PHP_EOL;
        }

        $propModel->strPropId = $propData['id'];
        $propModel->strName = $propData['name'];

        // $propModel->slug = $propData['slug'] . '2';

        //dont update slug if already set, because of seo
        if($propModel->slug === "" || $propModel->slug === null) {
            $propModel->slug = $propData['slug'];
        }

        $propModel->strAddress1 = $propData['address_line_1'];
        $propModel->strAddress2 = $propData['address_line_2'];
        $propModel->strCity = $propData['city'];
        $propModel->strState = $propData['state'];
        $propModel->strLocation = $propData['location'];
        $propModel->strCountry = $propData['country'];
        $propModel->strZip = $propData['zip'];
        $propModel->strPhone = $propData['phone'];
        $propModel->strDesc = $propData['description'];
        $propModel->dblBeds = $propData['beds'];
        $propModel->dblBaths = $propData['baths'];
        $propModel->strTurnDay = $propData['turn_day'];
        $propModel->strUnitType = $propData['unit_type'];
        $propModel->strComplex = $propData['complex'];
        $propModel->strArea = $propData['area'];
        $propModel->strType = $propData['type'];
        $propModel->intOccu = $propData['occu'];
        $propModel->dblRate = $propData['rate'];
        $propModel->strPropertyHeadLine = $propData['property_headline'];
        $propModel->strMapRef = $propData['map_ref'];
        $propModel->strDescPlainText = $propData['description_plain_text'];
        $propModel->strExternalMarketingUrl = $propData['external_marketing_url'];
        $propModel->strEscapiaId = $propData['code'];   
        $propModel->dblLatitude = $propData['lat'];
        $propModel->dblLongitude = $propData['lng'];

        $propModel->save();

        //download the images
        $addedImages = [];
        foreach ($prop['images'] as $index => $image) {
            $addedImages[] = $image['large']['url'];
            if(!PictureInfo::where('property_id', '=', $propModel->id)->where('strURL', '=', $image['large']['url'])->exists()) {
                $propImage = new PictureInfo;
                $propImage->property_id = $propModel->id;
                $propImage->picture_num = $index + 1;
                $propImage->strImageName = ($image['type'] === 'Floorplan') ? 'Floorplan' : $image['large']['number'];
                $propImage->strURL = $image['large']['url'];
                $propImage->thumbURL = $image['thumbnail']['url'];
                $propImage->largeURL = $image['large']['url'];
                $propImage->intWidth = $image['large']['width'];
                $propImage->intHeight = $image['large']['height'];
                $propImage->blnHasLargeImage = 1;
                $propImage->strImageHash = '';
                $propImage->save();
            } else {
                $propImage = PictureInfo::where('strURL', '=', $image['large']['url'])->first();
            }

            //save index
            $propImage->picture_num = $image['number'];
            $propImage->save();
        }
        PictureInfo::where('property_id', '=', $propModel->id)->whereNotIn('strURL', $addedImages)->delete();


        //assign reviews
        foreach ($prop['reviews'] as $review) {
            //check if review already added
            if (!PropertyReview::where('strProviderReviewID', '=', $review['id'])->exists()) {
                $reviewObj = new PropertyReview;
                $reviewObj->property_id = $propModel->id;
                $reviewObj->intReviewID = 0;
                $reviewObj->strProviderReviewID = $review['id'];
                $reviewObj->strProvider = 'Escapia';
                $reviewObj->strCOID = '';
                $reviewObj->strPropID = $propModel->strPropId;
                $reviewObj->intQuoteNumber = 0;
                $reviewObj->dblRating = $review['rating'];
                $reviewObj->strReview = $review['review'];
                $reviewObj->dtCheckInDate = $review['checkInDate'];
                $reviewObj->intNights = 0;
                $reviewObj->dtReviewDate = $review['reviewData'];
                $reviewObj->dtManagerResponseDate = '1969-12-31 19:00:00';
                $reviewObj->strGuestEmail = '';
                $reviewObj->strManagerResponse = '';
                $reviewObj->strTitle = $review['title'];
                $reviewObj->strDisplayName = $review['reviewerName'];
                $reviewObj->strReviewURL = '';
                $reviewObj->dblValueRating = 0;
                $reviewObj->dblCheckInRating = 0;
                $reviewObj->dblLocationRating = 0;
                $reviewObj->dblCleanRating = 0;
                $reviewObj->dblComfortRating = 0;
                $reviewObj->dblServiceRating = 0;
                $reviewObj->strMostLiked = '';
                $reviewObj->strLeastLiked = '';
                $reviewObj->strPersonalTips = '';
                $reviewObj->strReasonToSelect = '';
                $reviewObj->strGuestAddnDetails = '';
                $reviewObj->strRecommendToFriends = '';
                $reviewObj->strRecommendToSingles = '';
                $reviewObj->strRecommendToGroups = '';
                $reviewObj->strRecommendToHandicap = '';
                $reviewObj->strRecommendToOlder = '';
                $reviewObj->strRecommendToRugged = '';
                $reviewObj->strRecommendToLuxaryMinded = '';
                $reviewObj->strRecommendToFamilyWithKids = '';
                $reviewObj->strRecommendToFamilyWithTeenagers = '';
                $reviewObj->strGuestRecommendation = '';
                $reviewObj->show_on_property = 0;
                $reviewObj->show_on_homepage = 0;
                $reviewObj->save();
            }
        }

        //process availability
        $startDate = null;
        $endDate = null;
        NonAvailDates::where('property_id', '=', $propModel->id)->delete();

        if(count($prop['availability']) === 1) {
            //just unavailable
            $availability = $prop['availability'][0];
            $startDate = $availability['start'];
            $endDate = $availability['end'];

            $unavailableRecord = new NonAvailDates;
            $unavailableRecord->property_id = $propModel->id;
            $unavailableRecord->dtFromDate = $startDate;
            $unavailableRecord->dtToDate = $endDate;
            $unavailableRecord->strStayType = 'U';
            $unavailableRecord->intQuoteNum = 0;
            $unavailableRecord->save();
        } else {
            $lastInserted = null;

            foreach ($prop['availability'] as $availability) {
                // if($availability['value'] === 'A') {
                //     //check if there's an unavailable record for this date
                //     //if so then delete
                //     NonAvailDates::where('property_id', '=', $propModel->id)->where('dtFromDate', '=', $availability['start'])->where('dtToDate', '=', $availability['end'])->delete();
                // }

                if($availability['value'] === 'U' || $availability['value'] === 'O' || $availability['value'] === 'H') {
                    if(is_null($startDate)) {
                        $startDate = $availability['start'];
                        $endDate = $availability['end'];
                    } else {
                        //chained
                        //set end date
                        $endDate = $availability['end'];
                    }
                }

                if($availability['value'] === 'A' || $availability['value'] === 'I') {
                    if(!is_null($startDate) && !is_null($endDate)) {
                        //means chain broken
                        //add record
                        $unavailableRecord = new NonAvailDates;
                        $unavailableRecord->property_id = $propModel->id;
                        $unavailableRecord->dtFromDate = $startDate;
                        $unavailableRecord->dtToDate = $endDate;
                        $unavailableRecord->strStayType = 'U';
                        $unavailableRecord->intQuoteNum = 0;
                        $unavailableRecord->save();

                        $lastInserted = $endDate;

                        //reset
                        $startDate = null;
                        $endDate = null;
                        $lastInserted = true;
                    }
                }
            }

            if($lastInserted !== $prop['availability'][count($prop['availability']) - 1]['end']) {
                $unavailableRecord = new NonAvailDates;
                $unavailableRecord->property_id = $propModel->id;
                $unavailableRecord->dtFromDate = $startDate;
                $unavailableRecord->dtToDate = $endDate;
                $unavailableRecord->strStayType = 'U';
                $unavailableRecord->intQuoteNum = 0;
                $unavailableRecord->save();

                //reset
                $startDate = null;
                $endDate = null;
            }
        }

        //assign custom amenities
        foreach ($prop['amenities'] as $amenity) {
            // print_r($amenity);die();
            if(!CustomAmenity::where('property_id', '=', $propModel->id)->where('description', '=', $amenity)->exists()) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->save();
            }

            if(!Amenity::where('property_id', '=', $propModel->id)->where('strName', '=', $amenity)->exists()) {
                $amenityRecord = new Amenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->strName = $amenity;
                $amenityRecord->save();
            }
        }

        // get all amenities
        $amens = CustomAmenity::where('property_id', '=', $propModel->id)->get();
        $customAmenities = [];

        foreach ($amens as $amenity) {
            $customAmenities[] = $amenity->description;
        }
        // print_r($customAmenities);die();

        $res = CustomAmenity::where('property_id',$propModel->id)->delete();

        $addedIndex = 0;
        $addedAmen = [];

        // add fixed order
        // print_r($customAmenities);die();
        foreach ($customAmenities as $amenity) {
            if($this->contains(strtolower('Neighborhood:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 0;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('Max Guests:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 1;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('Children welcome'), strtolower($amenity)) || $this->contains(strtolower('Children:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 2;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('Bedrooms:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 3;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('Baths:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 4;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('Beds:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 5;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('A/C:'), strtolower($amenity)) || $this->contains(strtolower('Full AC:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 6;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('Pool:'), strtolower($amenity)) || $this->contains(strtolower('Pool'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 7;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('Spa:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 8;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }

            if($this->contains(strtolower('Linen service:'), strtolower($amenity))) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 9;
                $amenityRecord->save();
                $addedIndex++;
                $addedAmen[] = $amenity;
            }
        }

        sort($customAmenities);
        // print_r($addedAmen);die();
        foreach ($customAmenities as $amenity) {
            if (!in_array($amenity, $addedAmen)) {
                $amenityRecord = new CustomAmenity;
                $amenityRecord->property_id = $propModel->id;
                $amenityRecord->description = $amenity;
                $amenityRecord->order = 9 + $addedIndex;
                $amenityRecord->save();
                $addedIndex++;
            }
        }


        echo 'Finished processing property with id: ' . $prop['id'];
        echo PHP_EOL;
    }

    public function contains($needle, $haystack)
    {
        return strpos($haystack, $needle) !== false;
    }
}
