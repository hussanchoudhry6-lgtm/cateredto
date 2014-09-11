<?php

return array(

	/**
	 * Model title
	 *
	 * @type string
	 */
	'title' => 'Standard Amenities',

	/**
	 * The singular name of your model
	 *
	 * @type string
	 */
	'single' => 'Standard Amenity',

	/**
	 * The class name of the Eloquent model that this config represents
	 *
	 * @type string
	 */
	'model' => 'StandardAmenity',

	/**
	 * The columns array
	 *
	 * @type array
	 */
	'columns' => array(
		'name' => array(
			'title' => 'Name'
		),
	),

	/**
	 * The edit fields array
	 *
	 * @type array
	 */
	'edit_fields' => array(
		'name' => array(
			'type' => 'text',
			'title' => 'Name'
		),
	),

	/**
	 * The filter fields
	 *
	 * @type array
	 */
	'filters' => array(
        'name' => array(
            'type' => 'text',
            'title' => 'Name',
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
		'name' => 'required',
	),

	/**
	 * The sort options for a model
	 *
	 * @type array
	 */
	'sort' => array(
		'field' => 'name',
		'direction' => 'asc',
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
