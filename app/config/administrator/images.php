<?php

return array(

    /**
     * Model title
     *
     * @type string
     */
    'title' => 'Images',

    /**
     * The singular name of your model
     *
     * @type string
     */
    'single' => 'image',

    /**
     * The class name of the Eloquent model that this config represents
     *
     * @type string
     */
    'model' => 'CmsImage',

    /**
     * The columns array
     *
     * @type array
     */
    'columns' => array(
        'name' => array(
            'title' => 'Name'
        ),
        'image' => array(
            'title' => 'Image',
            'output' => '<img src="' . Config::get('laravel-blog::images.main_image.sizes.thumbnail.dir') . '(:value)" height="100" />',
        ),
        'caption' => array(
            'title' => 'Caption'
        ),
        'created_at' => array(
            'title' => 'Created At'
        ),
        'updated_at' => array(
            'title' => 'Updated At'
        ),
    ),

    /**
     * The edit fields array
     *
     * @type array
     */
    'edit_fields' => array(
        'name' => array(
            'title' => 'Name',
            'type' => 'text',
        ),
        'image' => array(
            'title' => 'Image',
            'type' => 'image',
            'naming' => 'random',
            'location' => public_path() . Config::get('laravel-blog::images.main_image.original.dir'),
            'size_limit' => 5,
            'sizes' => array(
                array(
                    Config::get('laravel-blog::images.main_image.sizes.thumbnail.width'),
                    Config::get('laravel-blog::images.main_image.sizes.thumbnail.height'),
                    Config::get('laravel-blog::images.main_image.sizes.thumbnail.method'),
                    public_path() . Config::get('laravel-blog::images.main_image.sizes.thumbnail.dir'),
                    100
                ),
                array(
                    Config::get('laravel-blog::images.main_image.sizes.resized.width'),
                    Config::get('laravel-blog::images.main_image.sizes.resized.height'),
                    Config::get('laravel-blog::images.main_image.sizes.resized.method'),
                    public_path() . Config::get('laravel-blog::images.main_image.sizes.resized.dir'),
                    100
                ),
            ),
        ),
        'caption' => array(
            'title' => 'Caption',
            'type' => 'text',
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
        'name' => array(
            'title' => 'Name',
        ),
        'created_at' => array(
            'title' => 'Created At',
            'type' => 'date',
        ),
        'updated_at' => array(
            'title' => 'Updated At',
            'type' => 'date',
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
        'name' => 'required|max:255',
        'image' => 'required|max:255',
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
