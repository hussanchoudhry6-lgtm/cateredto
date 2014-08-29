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
	'model' => 'SpecialsInfo',

	/**
	 * The columns array
	 *
	 * @type array
	 */
	'columns' => array(
		'coupon' => array(
			'title' => 'Coupon'
		),
		'description' => array(
			'title' => 'Description'
		),
		'created_at' => array(
			'title' => 'Created At'
		),
		'updated_at' => array(
			'title' => 'Last Updated'
		),
	),

	/**
	 * The edit fields array
	 *
	 * @type array
	 */
	'edit_fields' => array(
		'Property' => array(
			'title' => 'Property',
			'type' => 'relationship',
			'name_field' => 'strName',
		),
		'coupon' => array(
			'type' => 'text',
			'title' => 'Coupon'
		),
		'description' => array(
			'type' => 'textarea',
			'title' => 'Description'
		),
		'type' => array(
			'type' => 'enum',
			'title' => 'Type',
			'options' => array('percent', 'fixed'),
		),
		'amount_fixed' => array(
			'type' => 'number',
			'title' => 'Amount Fixed'
		),
		'amount_percent' => array(
			'type' => 'number',
			'title' => 'Amount Percentage'
		),
		'book_from' => array(
			'type' => 'date',
			'title' => 'Book From'
		),
		'book_thro' => array(
			'type' => 'date',
			'title' => 'Book Through'
		),
		'arrival_from' => array(
			'type' => 'date',
			'title' => 'Arrival From'
		),
		'arrival_thro' => array(
			'type' => 'date',
			'title' => 'Arrival Through'
		),
		'min_nights' => array(
			'type' => 'number',
			'title' => 'Minimum Nights'
		),
		'max_nights' => array(
			'type' => 'number',
			'title' => 'Maximum Nights'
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
		'Property' => 'required',
		'coupon' => 'required',
		'description' => 'required',
		'type' => 'required',
		'amount_fixed' => 'required',
		'amount_percent' => 'required',
		'book_from' => 'required',
		'book_thro' => 'required',
		'arrival_from' => 'required',
		'arrival_thro' => 'required',
		'min_nights' => 'required',
		'max_nights' => 'required',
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
