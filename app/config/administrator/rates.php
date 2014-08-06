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
        'type' => array(
            'title' => 'Type'
        ),
        'description' => array(
            'title' => 'Description'
        ),
        'flat_rate' => array(
            'title' => 'Flat Rate'
        ),
        // 'two_person' => array(
        //     'title' => '2 Person'
        // ),
        'four_person' => array(
            'title' => '4 Person'
        ),
        // 'six_person' => array(
        //     'title' => '6 Person'
        // ),
        'eight_person' => array(
            'title' => '8 Person'
        ),
        // 'created_at' => array(
        //     'title' => 'Created At'
        // ),
        // 'updated_at' => array(
        //     'title' => 'Last Updated'
        // ),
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
        'type' => array(
            'title' => 'Type',
            'type' => 'enum',
            'options' => array('season', 'holiday'),
        ),
        'description' => array(
            'title' => 'Description',
            'type' => 'text',
        ),
        'flat_rate' => array(
            'title' => 'Flat Rate',
            'type' => 'number',
            'symbol' => '$',
        ),
        'two_person' => array(
            'title' => '2 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'four_person' => array(
            'title' => '4 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'six_person' => array(
            'title' => '6 Person',
            'type' => 'number',
            'symbol' => '$',
        ),
        'eight_person' => array(
            'title' => '8 Person',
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
        'type' => 'required',
        'description' => 'required|max:255',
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
