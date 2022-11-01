<?php

use Designwerk\Common\ResourceController;
use Carbon\Carbon;

class SpecialController extends ResourceController
{


    public function __construct(Special $model)
    {
        parent::__construct($model);
    }

    /**
     * Display a simple listing of the resources
     *
     * @return Response
     */
    public function index()
    {
        $models = Special::vague()->get();
        $this->setAppends($models, ['links']);
        // return $models;

        $today = Carbon::now();

        $props = $models->toArray();
        $excludePropIDs = [67, 61, 8];

        for ($x = 0; $x < count($props); $x++) {
            // check if last minute special
            if($props[$x]['id'] == '1') {
                $filteredProps = [];

                $propsInSpecial = $props[$x]["property_specials"];
                $queryString = "select (";

                for ($y = 0; $y < count($propsInSpecial); $y++) {

                    for ($dayx = 0; $dayx < 30; $dayx++) {
                        $specPropId = $propsInSpecial[$y]['property_id'];
                        $windowString = "select count(*) from `non_avail_dates` where `property_id` = '$specPropId' and (";

                        $windowInc = $today->copy()->addDays($dayx);
                        for ($windowx = 0; $windowx < 5; $windowx++) {
                            $injDate = $windowInc->toDateString();
                            if($windowx == 0) {
                                $windowString .= "('$injDate' between dtFromDate and dtToDate)";
                            } else {
                                $windowString .= " OR ('$injDate' between dtFromDate and dtToDate)";
                            }
                            $windowInc = $windowInc->addDay();
                        }

                        if($dayx == 29) {
                            $queryString .= $windowString . "))) as prop_" . $specPropId . "_window_$dayx, (";
                        } else if($dayx == 0) {
                            $queryString .= $windowString . ")) as prop_" . $specPropId . "_window_$dayx, (select count(*) from `non_avail_dates` where `property_id` = '$specPropId' and (";
                        } else {
                            $queryString .= $windowString . "))) as prop_" . $specPropId . "_window_$dayx, (select count(*) from `non_avail_dates` where `property_id` = '$specPropId' and (";
                        }
                        
                    }
                }

                $queryString = substr($queryString, 0, -3);
                $queryString .= " from `non_avail_dates` LIMIT 1;";

                $counts = DB::select($queryString)[0];

                for ($y = 0; $y < count($propsInSpecial); $y++) {
                    $windowAvail = false;
                    $specPropId = $propsInSpecial[$y]['property_id'];

                    if (in_array($specPropId, $excludePropIDs)) {
                        continue;
                    }
                    
                    for ($dayx = 0; $dayx < 30; $dayx++) {
                        if($counts->{"prop_" . $specPropId . "_window_$dayx"} == 0) {
                            $windowAvail = true;
                        }
                    }

                    if ($windowAvail) {
                        $filteredProps[] = $propsInSpecial[$y];
                    }
                }

                $props[$x]["property_specials"] = $filteredProps;
            }
        }

        return $props;
    }

    function getQuery($sql){
        $query = str_replace(array('?'), array('\'%s\''), $sql->toSql());
        $query = vsprintf($query, $sql->getBindings());     
        return $query;
    }

    public function show($id)
    {
        return Special::detailed()
                ->where('slug', $id)
                ->firstOrFail();
    }

}
