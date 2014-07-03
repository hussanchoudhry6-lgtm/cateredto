<?php

class ReviewsSeeder extends Seeder
{
    public function run()
    {
        $properties = Property::select('id', 'strPropId')->get();

        $traverser = App::make('HATraverser');
        echo "Downloading reviews from HomeAway API.\n";

        foreach ($properties as $p) {

            $reviews = HA::getReviews(array(
                'strPropID' => $p->strPropId,
            ));

            $relation = new stdClass();
            $relation->arrPropertyReviews = $reviews;
            $traverser->processRelations($p, $relation);
        }
    }
}
