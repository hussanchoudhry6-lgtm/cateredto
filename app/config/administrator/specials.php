<?php

return array(

	/**
	 * Model title
	 *
	 * @type string
	 */
	'title' => 'Specials',

	/**
	 * The singular name of your model
	 *
	 * @type string
	 */
	'single' => 'special',

	/**
	 * The class name of the Eloquent model that this config represents
	 *
	 * @type string
	 */
	'model' => 'Special',

	/**
	 * The columns array
	 *
	 * @type array
	 */
	'columns' => array(
		'title' => array(
			'title' => 'Title'
		),
		'description' => array(
			'title' => 'Description'
		),
		'amount' => array(
			'title' => 'Amount'
		),
	),

	/**
	 * The edit fields array
	 *
	 * @type array
	 */
	'edit_fields' => array(
        'main_image' => array(
            'title' => 'Main Image',
            'type' => 'image',
            'naming' => 'random',
            'location' => public_path(Config::get('cms.specials.imagedir')),
            'size_limit' => 5,
            'sizes' => array(
                array(
                    300,
                    240,
                    'landscape',
                    public_path(Config::get('cms.specials.thumbdir')),
                    100
                ),
            ),
        ),
		'all_properties' => array(
			'title' => 'All Properties',
			'type' => 'bool',
		),
		'properties' => array(
			'title' => 'Property',
			'type' => 'relationship',
			'name_field' => 'strName',
            'sort_field' => 'order',
		),
		'coupon' => array(
			'type' => 'text',
			'title' => 'Coupon'
		),
		'title' => array(
			'type' => 'text',
			'title' => 'Title'
		),
		'description' => array(
			'type' => 'textarea',
			'title' => 'Description'
		),
		'type' => array(
			'type' => 'enum',
			'title' => 'Type',
			'options' => array('percent', 'fixed'),
			'value' => 'percent',
		),
		'amount' => array(
			'type' => 'number',
			'title' => 'Amount'
		),
		'book_from' => array(
			'type' => 'date',
			'title' => 'Book From'
		),
		'book_thru' => array(
			'type' => 'date',
			'title' => 'Book Through'
		),
		'arrival_from' => array(
			'type' => 'date',
			'title' => 'Arrival From'
		),
		'arrival_thru' => array(
			'type' => 'date',
			'title' => 'Arrival Through'
		),
		'min_nights' => array(
			'type' => 'number',
			'title' => 'Minimum Nights',
			'value' => 5,
		),
		'max_nights' => array(
			'type' => 'number',
			'title' => 'Maximum Nights',
			'value' => 89,
		),
		'hide_arrival_dates' => array(
			'type' => 'bool',
			'title' => 'Hide Arrival Dates'
		),

	),

	/**
	 * The filter fields
	 *
	 * @type array
	 */
	'filters' => array(
		'coupon' => array(
			'title' => 'Coupon',
		),
		'all_properties' => array(
			'title' => 'All Properties',
			'type' => 'bool',
		),
        'properties' => array(
            'title' => 'Property',
            'type' => 'relationship',
            'name_field' => 'strName',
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
		'main_image' => '',
		'all_properties' => '',
		'coupon' => 'required',
		'description' => 'required',
		'type' => 'required|in:percent,fixed',
		'amount' => 'required|integer',
		'book_from' => '',
		'book_thru' => '',
		'arrival_from' => '',
		'arrival_thru' => '',
		'min_nights' => 'required|integer',
		'max_nights' => 'required|integer',
	),

	/**
	 * The sort options for a model
	 *
	 * @type array
	 */
	'sort' => array(
		'field' => 'updated_at',
		'direction' => 'desc',
	),

	/**
	 * If provided, this is run to construct the front-end link for your model
	 *
	 * @type function
	 */
	'link' => function($model)
		{

		},

);
