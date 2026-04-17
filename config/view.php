<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Most Laravel applications load all of their views from the application's
    | "resources/views" directory. However, you are free to tell Laravel
    | what other directories you wish to be used by the view loader.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | This is the path to the compiled version of the views. In practice,
    | this means the file path that is used to store the rendered views.
    |
    */

    'compiled' => realpath(storage_path('framework/views')),

];