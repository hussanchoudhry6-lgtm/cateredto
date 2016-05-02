<?php

use Carbon\Carbon;

return array(

    /**
     * Model title
     *
     * @type string
     */
    'title' => 'Reviews',

    /**
     * The singular name of your model
     *
     * @type string
     */
    'single' => 'review',

    /**
     * The class name of the Eloquent model that this config represents
     *
     * @type string
     */
    'model' => 'PropertyReview',

    /**
     * The columns array
     *
     * @type array
     */
    'columns' => array(
        'property_strName' => array(
            'title' => 'Property',
            'relationship' => 'property',
            'select' => '(:table).strName',
        ),
        'dblRating' => array(
            'title' => 'Rating'
        ),
        'strTitle' => array(
            'title' => 'Title'
        ),
        'show_on_property' => array(
            'title' => 'Show',
            'select' => "IF((:table).show_on_property, 'yes', 'no')",
        ),
        'show_on_homepage' => array(
            'title' => 'Home',
            'select' => "IF((:table).show_on_homepage, 'yes', 'no')",
        ),
        'manual_review' => array(
            'title' => 'Manual review'
        ),
        'dtReviewDate' => array(
            'title' => 'Review Date',
        ),
        'created_at' => array(
            'title' => 'Created At',
        ),
        'updated_at' => array(
            'title' => 'Updated At',
        ),
    ),

    /**
     * The edit fields array
     *
     * @type array
     */
    'edit_fields' => array(
        'property' => array(
            'title' => 'Property',
            'type' => 'relationship',
            'name_field' => 'strName',
            'editable' => true,
        ),
        'strDisplayName' => array(
            'title' => 'Customer Name',
            'editable' => true,
        ),
        'dblRating' => array(
            'title' => 'Rating',
            'type' => 'number',
            'min_value' => 0.0,
            'max_value' => 5.0,
            'editable' => true,
        ),
        'dtCheckInDate' => array(
            'title' => 'Check In Date',
            'type' => 'date',
            'editable' => true,
        ),
        'intNights' => array(
            'title' => 'Nights Stayed',
            'type' => 'number',
            'editable' => true,
        ),
        'dtReviewDate' => array(
            'title' => 'Review Date',
            'type' => 'date',
            'editable' => true,
            'value' => Carbon::now()->toDateTimeString(),
        ),
        'strTitle' => array(
            'title' => 'Title',
            'type' => 'text',
            'editable' => true,
        ),
        'strReview' => array(
            'title' => 'Review',
            'type' => 'textarea',
            'editable' => true,
        ),
        'manual_review' => array(
            'title' => 'Manual review',
            'type' => 'bool',
            'value' => true,
            'visible' => false,
        ),
        'show_on_property' => array(
            'title' => 'Show on Property',
            'type' => 'bool',
        ),
        'show_on_homepage' => array(
            'title' => 'Show on Home Page',
            'type' => 'bool',
        ),
        'strManagerResponse' => array(
            'title' => 'Manager Response',
            'editable' => true,
            'type' => 'textarea'
        ),
    ),

    /**
     * The filter fields
     *
     * @type array
     */
    'filters' => array(
        'property' => array(
            'title' => 'Property',
            'type' => 'relationship',
            'name_field' => 'strName',
        ),
        'dblRating' => array(
            'title' => 'Rating',
            'type' => 'number',
        ),
        'show_on_property' => array(
            'title' => 'Show on Property',
            'type' => 'bool',
        ),
        'show_on_homepage' => array(
            'title' => 'Show on Home Page',
            'type' => 'bool',
        ),
    ),

    /**
     * The width of the model's edit form
     *
     * @type int
     */
    'form_width' => 500,

    /**
     * The validation rules for the form, based on the Laravel validation class
     *
     * @type array
     */
    'rules' => array(

    ),

    /**
     * The sort options for a model
     *
     * @type array
     */
    'sort' => array(
        'field' => 'dtReviewDate',
        'direction' => 'desc',
    ),

    /**
     * If provided, this is run to construct the front-end link for your model
     *
     * @type function
     */
    'link' => function($model)
        {
            return $model->strReviewURL;
        },

);
