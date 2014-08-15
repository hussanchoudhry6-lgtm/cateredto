<?php

class ReviewSeeder extends Seeder
{
    public function run()
    {
        DB::table('reviews')->truncate();

        $properties = Property::select('id', 'strPropId')->get();

        $traverser = App::make('HATraverser');
        echo "Downloading reviews from HomeAway API.\n";

        foreach ($properties as $p) {

            $reviews = HA::getReviews(array(
                'strPropID' => $p->strPropId,
            ));

            $relation = new stdClass();
            $relation->arrReviews = $reviews;
            $traverser->processRelations($p, $relation);
        }

        // @TODO remove at production
        DB::table('reviews')->update(['show_on_homepage' => 1, 'show_on_property' => 1]);
    }
}
