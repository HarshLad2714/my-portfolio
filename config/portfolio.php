<?php

return [
    /*
    | Override in .env with your profile URLs (full https:// links).
    | Set a key to empty string to hide that icon.
    */
    'social' => [
        'instagram' => env('SOCIAL_INSTAGRAM_URL') ?: 'https://www.instagram.com/msd07_harshlad_20?igsh=NHp1Y3h1NWhxZ2E1',
        'linkedin' => env('SOCIAL_LINKEDIN_URL') ?: 'https://www.linkedin.com/in/harsh-lad-aa36a316b/',
        'twitter' => env('SOCIAL_TWITTER_URL') ?: 'https://x.com/HarshLad2714',
        'github' => env('SOCIAL_GITHUB_URL') ?: 'https://github.com/HarshLad2714',
    ],
];
