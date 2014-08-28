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
		'strPropId' => array(
			'name' => 'Name',
			'title' => 'Property ID'
		),
		'strDesc' => array(
			'name' => 'Name',
			'title' => 'Description'
		),
		'dtExpDate' => array(
			'name' => 'Name',
			'title' => 'Expires'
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
		'strDesc' => array(
			'name' => 'strDesc',
			'type' => 'text',
			'title' => 'Description'
		),
		'Property' => array(
			'title' => 'Property',
			'type' => 'relationship',
			'name_field' => 'strName',
		),
//		'dtExpDate' => array(
//			'name' => 'Name',
//			'title' => 'Expires',
//			'type' => 'datetime'
//		),
//		'created_at' => array(
//			'title' => 'Created',
//			'type' => 'datetime',
//			'editable' => false,
//		),
//		'updated_at' => array(
//			'title' => 'Updated',
//			'type' => 'datetime',
//			'editable' => false,
//		),
	),

	/**
	 * The filter fields
	 *
	 * @type array
	 */
	'filters' => array(
		'name' => array(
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
		'strDesc' => 'required',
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
