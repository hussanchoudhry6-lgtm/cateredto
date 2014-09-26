<?php

return array(

    /**
     * Model title
     *
     * @type string
     */
    'title' => 'Rates',

    /**
     * The singular name of your model
     *
     * @type string
     */
    'single' => 'rate',

    /**
     * The class name of the Eloquent model that this config represents
     *
     * @type string
     */
    'model' => 'Rate',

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
        'year' => array(
            'title' => 'Year'
        ),
        'type' => array(
            'title' => 'Type'
        ),
        'rate_2' => array(
            'title' => '2 Person'
        ),
        'rate_4' => array(
            'title' => '4 Person'
        ),
        'rate_6' => array(
            'title' => '6 Person'
        ),
        'rate_8' => array(
            'title' => '8 Person'
        ),
        'rate_10' => array(
            'title' => '10 Person'
        ),
        'rate_12' => array(
            'title' => '12 Person'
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
        ),
        'year' => array(
            'title' => 'Type',
        ),
        'type' => array(
            'title' => 'Type',
            'type' => 'enum',
            'options' => array('Winter', 'Summer', 'Thanksgiving', 'Christmas/New Years', 'Presidents Day'),
        ),
        'rate_2' => array(
            'title' => '2 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'rate_4' => array(
            'title' => '4 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'rate_6' => array(
            'title' => '6 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'rate_8' => array(
            'title' => '8 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'rate_10' => array(
            'title' => '10 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'rate_12' => array(
            'title' => '12 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'created_at' => array(
            'title' => 'Created',
            'type' => 'datetime',
            'editable' => false,
        ),
        'updated_at' => array(
            'title' => 'Updated',
            'type' => 'datetime',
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
        'type' => array(
            'title' => 'Type',
            'type' => 'enum',
            'options' => array('Winter', 'Summer', 'Thanksgiving', 'Christmas/New Years', 'Presidents Day'),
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
        'property_id' => 'required',
        'year' => 'required',
        'type' => 'required',
    ),

    /**
     * The sort options for a model
     *
     * @type array
     */
    'sort' => array(
        'field' => 'property_id',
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
