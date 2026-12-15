<?php

// FOUNDATION_* are the current setting names. The earlier RDX_* names
// still work for the donation link and contact form switch, but not the email.
$donationUrl = env('FOUNDATION_DONATION_URL', env('RDX_DONATION_URL'));

return [
    'name' => 'អង្គការអានដើម្បីអនាគត',
    'name_en' => 'Reading for the Future',
    'registration_id' => '10039374433',

    // Photos for the Home, About Us, Our Mission, What We Do, and Get Involved pages. Paste a share link between the quotes.
    // Google Drive, Dropbox, and direct https image links work.
    // Leave empty to use a file from public/foundation/photos instead.
    'photos' => [
        // Home (these show the current pictures until you add a photo)
        'home-top' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSKLdbgXhEgEUqRXBTo11EWtoaKkVbFnuvgkaUKCV3Vy5UFz71k7QKxyRbt&s=10',
        'home-middle' => 'https://asiafoundation.org/wp-content/uploads/2026/09/Lets-Read_Cambodia-MoEYS_Lets-Read-and-Play_.jpg',

        // About Us (shows the library illustration until you add a photo)
        'about-us' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSKLdbgXhEgEUqRXBTo11EWtoaKkVbFnuvgkaUKCV3Vy5UFz71k7QKxyRbt&s=10',

        // Our Mission (shows the library illustration until you add a photo)
        'our-mission' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSKLdbgXhEgEUqRXBTo11EWtoaKkVbFnuvgkaUKCV3Vy5UFz71k7QKxyRbt&s=10',

        // What We Do (these show a picture from the site until you add a photo)
        'village-library' => 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgX95JpqSmkEeqM87pY_3AssiT2y1sDpIIzD-MdDiJwh4qJqh73icowFITnsHXC68Wn4RwVh_BnTywgdwSqLwYzhfl7xPxmZQQ7VUawm9VunEeS2MhyPNEdnaz6Ex6s554uNXwvG5hGbLYW/s1600/IMG_1298.JPG',
        'school-books' => 'https://www.khmertimeskh.com/wp-content/uploads/2019/09/P7.-Top-2.jpg',
        'study-materials' => 'https://www.khmertimeskh.com/wp-content/uploads/2024/02/75600.jpg',

        // Get Involved
        'share-books' => 'https://naturalkhmerlanguage.wordpress.com/wp-content/uploads/2018/12/floating-garden-lowres-001.jpg?w=640',
        'give-study-materials' => 'https://pacif-ics.com/wp-content/uploads/2024/06/depositphotos_162147310-stock-photo-school-and-office-supplies-school.webp',
        'give-your-time' => 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgX95JpqSmkEeqM87pY_3AssiT2y1sDpIIzD-MdDiJwh4qJqh73icowFITnsHXC68Wn4RwVh_BnTywgdwSqLwYzhfl7xPxmZQQ7VUawm9VunEeS2MhyPNEdnaz6Ex6s554uNXwvG5hGbLYW/s1600/IMG_1298.JPG',
    ],

    'contact_email' => env('FOUNDATION_CONTACT_EMAIL', 'support@read4future.org'),
    'contact_form_enabled' => env('FOUNDATION_CONTACT_FORM_ENABLED', env('RDX_CONTACT_FORM_ENABLED', false)),
    'donation_url' => is_string($donationUrl)
        && filter_var($donationUrl, FILTER_VALIDATE_URL)
        && parse_url($donationUrl, PHP_URL_SCHEME) === 'https'
        ? $donationUrl
        : null,
];
