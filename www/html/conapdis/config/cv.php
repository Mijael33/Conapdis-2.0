<?php

return [
    // Minimum requirements to consider sections complete
    'requirements' => [
        'skills_min' => 3,
        'languages_min' => 1,
        'academic_min' => 1,
        'experience_min' => 1,
        'references_min' => 1,
        'courses_min' => 0, // optional
        'photo_required' => false,
    ],

    // Weights used to compute a 0..100 score
    'weights' => [
        'profile' => 20,
        'skills' => 15,
        'languages' => 10,
        'academic' => 15,
        'experience' => 25,
        'references' => 10,
        'courses' => 5,
        'photo' => 0,
    ],

    // Minimum score to be considered complete
    'threshold' => 100,
];
