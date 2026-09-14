<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Form submission notifications
    |--------------------------------------------------------------------------
    |
    | When a public form of the given type is submitted, a copy of its contents
    | is emailed to the address listed here (in addition to being stored in the
    | submissions table). Set a value to null to disable email for that type.
    |
    */

    'notifications' => [
        'volunteer' => env('VOLUNTEER_FORM_INBOX', 'volunteers@heartsandmind.org'),
    ],

];
