<?php

return array(

    /**
     * Model title
     *
     * @type string
     */
    'title' => 'Custom Amenities',

    /**
     * The singular name of your model
     *
     * @type string
     */
    'single' => 'Custom Amenity',

    /**
     * The class name of the Eloquent model that this config represents
     *
     * @type string
     */
    'model' => 'CustomAmenity',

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
        'description' => array(
            'title' => 'Name'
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
        'description' => array(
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
        'property' => array(
            'title' => 'Property',
            'type' => 'relationship',
            'name_field' => 'strName',
        ),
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
        'property_id' => 'required',
        'description' => 'required',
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
            return '/#!/villa/' . $model->property->slug;
        },

);
