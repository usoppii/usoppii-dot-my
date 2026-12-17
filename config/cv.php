<?php

/*
|--------------------------------------------------------------------------
| CV Content
|--------------------------------------------------------------------------
|
| Everything shown on the CV page. Replace each "TODO" before launch. To add
| another job, school, or skill group, copy an existing entry. A link with
| a null "url" shows as plain text.
|
*/

return [

    'name' => 'TODO: your name',
    'title' => 'TODO: job title',
    'location' => 'TODO: city, country',
    'summary' => 'TODO: one or two sentences on what you do and the role you want.',

    'links' => [
        ['label' => 'Email', 'text' => 'TODO: email address', 'url' => null],
        ['label' => 'GitHub', 'text' => 'TODO: GitHub username', 'url' => null],
        ['label' => 'LinkedIn', 'text' => 'TODO: LinkedIn username', 'url' => null],
    ],

    'experience' => [
        [
            'role' => 'TODO: role',
            'company' => 'TODO: company',
            'start' => 'TODO: start',
            'end' => 'TODO: end',
            'highlights' => [
                'TODO: something you built or improved, with the result',
            ],
        ],
    ],

    'skills' => [
        ['group' => 'TODO: skill group', 'items' => ['TODO: skill', 'TODO: skill']],
    ],

    'education' => [
        [
            'qualification' => 'TODO: qualification',
            'school' => 'TODO: school',
            'start' => 'TODO: start',
            'end' => 'TODO: end',
        ],
    ],

];
