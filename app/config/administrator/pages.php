<?php

return array(

    /**
     * Model title
     *
     * @type string
     */
    'title' => 'Pages',

    /**
     * The singular name of your model
     *
     * @type string
     */
    'single' => 'pages',

    /**
     * The class name of the Eloquent model that this config represents
     *
     * @type string
     */
    'model' => 'Page',

    /**
     * The columns array
     *
     * @type array
     */
    'columns' => array(
        'name' => array(
            'name' => 'Name'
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
        'name' => array(
            'title' => 'Name',
            'type' => 'text',
            'editable' => false,
        ),
        'slug' => array(
            'title' => 'Slug',
            'type' => 'text',
            'editable' => false,
            'visible' => function($model)
                {
                    return $model->exists;
                },
        ),
        'content' => array(
            'title' => 'Page content',
            'type' => 'wysiwyg',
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

    'form_width' => 800,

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

    'action_permissions'=> array(
        'create' => function($model)
        {
            return false;
        },
        'delete' => function($model)
        {
            return false;
        },
    ),

);
