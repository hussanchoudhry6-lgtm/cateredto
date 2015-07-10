<?php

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
            'editable' => false,
        ),
        'dblRating' => array(
            'title' => 'Rating',
            'editable' => false,
        ),
        'strTitle' => array(
            'title' => 'Title',
            'type' => 'text',
            'editable' => false,
        ),
        'strReview' => array(
            'title' => 'Review',
            'type' => 'text',
            'editable' => false,
        ),
        'show_on_property' => array(
            'title' => 'Show on Property',
            'type' => 'bool',
        ),
        'show_on_homepage' => array(
            'title' => 'Show on Home Page',
            'type' => 'bool',
        ),
        'strDisplayName' => array(
            'title' => 'Display Name',
            'editable' => false,
        ),
        'dtCheckInDate' => array(
            'title' => 'Check In Date',
            'editable' => false,
        ),
        'intNights' => array(
            'title' => 'Nights Stayed',
            'editable' => false,
        ),
        'dtReviewDate' => array(
            'title' => 'Review Date',
            'editable' => false,
        ),
        'strManagerResponse' => array(
            'title' => 'Manager Response',
            'editable' => false,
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
