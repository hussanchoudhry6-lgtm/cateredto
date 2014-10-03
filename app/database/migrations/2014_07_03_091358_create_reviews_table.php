<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReviewsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('reviews', function(Blueprint $table)
		{
    		$table->engine = 'InnoDB';

			$table->increments('id');
			$table->integer('property_id')->unsigned()->default(0);
			$table->integer('intReviewID');
			$table->string('strProviderReviewID');
			$table->string('strProvider');
			$table->string('strCOID', 4);
			$table->string('strPropID', 3);
			$table->integer('intQuoteNumber');
			$table->decimal('dblRating', 3, 1);
			$table->text('strReview');
			$table->date('dtCheckInDate');
			$table->integer('intNights');
			$table->datetime('dtReviewDate');
			$table->datetime('dtManagerResponseDate');
			$table->string('strGuestEmail');
			$table->text('strManagerResponse');
			$table->string('strTitle');
			$table->string('strDisplayName');
			$table->string('strReviewURL');
			$table->decimal('dblValueRating', 3, 1);
			$table->decimal('dblCheckInRating', 3, 1);
			$table->decimal('dblLocationRating', 3, 1);
			$table->decimal('dblCleanRating', 3, 1);
			$table->decimal('dblComfortRating', 3, 1);
			$table->decimal('dblServiceRating', 3, 1);
			$table->string('strMostLiked');
			$table->string('strLeastLiked');
			$table->string('strPersonalTips');
			$table->string('strReasonToSelect');
			$table->string('strGuestAddnDetails');
			$table->string('strRecommendToFriends', 1);
			$table->string('strRecommendToSingles', 1);
			$table->string('strRecommendToGroups', 1);
			$table->string('strRecommendToHandicap', 1);
			$table->string('strRecommendToOlder', 1);
			$table->string('strRecommendToRugged', 1);
			$table->string('strRecommendToLuxaryMinded', 1);
			$table->string('strRecommendToFamilyWithKids', 1);
			$table->string('strRecommendToFamilyWithTeenagers', 1);
			$table->string('strGuestRecommendation');

			$table->boolean('show_on_property');
			$table->boolean('show_on_homepage');

			$table->timestamps();


			$table->index(array('property_id', 'dtReviewDate'));
			$table->unique('intReviewID');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('reviews');
	}

}
