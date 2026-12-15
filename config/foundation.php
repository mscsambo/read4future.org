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
        'home-top' => 'https://scontent.fpnh10-1.fna.fbcdn.net/v/t39.30808-6/500136909_1030182942628573_8931598860083622242_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=103&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeHbK1978jPe_asdnEAyLcQtk4H66hzos-mTgfrqHOiz6e0mOPSrUEhkZLhMut3Jx51qnTfojyTP2-udoBfoBtdp&_nc_ohc=UABH7rfa3W0Q7kNvwGbUJ8A&_nc_oc=AdptzbG6Ka3pL66L3N2MccQofTyacIgyDhaobRlzWJOwysxuQNIb_ho6P_Gy_Fxdfmk&_nc_zt=23&_nc_ht=scontent.fpnh10-1.fna&_nc_gid=joJ-EHIyLZr6OyOCiNb2Zw&_nc_ss=7b3a8&oh=00_AQWj9Q7OOtxYVE5xayS2NfrdZ1QfNrA3ilHaW6Pg_WAU1g&oe=6B26D522',
        'home-middle' => 'https://asiafoundation.org/wp-content/uploads/2026/09/Lets-Read_Cambodia-MoEYS_Lets-Read-and-Play_.jpg',

        // About Us (shows the library illustration until you add a photo)
        'about-us' => 'https://scontent.fpnh5-3.fna.fbcdn.net/v/t39.30808-6/500136909_1030182942628573_8931598860083622242_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=103&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeHbK1978jPe_asdnEAyLcQtk4H66hzos-mTgfrqHOiz6e0mOPSrUEhkZLhMut3Jx51qnTfojyTP2-udoBfoBtdp&_nc_ohc=FsLQt2A-rf0Q7kNvwFvSw9p&_nc_oc=Adqic-neuvSG8fN8s2TZDHtUf1j-pWHNZVt15aWjAtlB_0GX0Tv4BYhId8taKnT4j6g&_nc_zt=23&_nc_ht=scontent.fpnh5-3.fna&_nc_gid=BLO4o0cLReItjKtXP0K8ew&_nc_ss=7b3a8&oh=00_AQWSYOR3pVOT8K5OoAC-RHNQLYHQd7RlRF0UKQqMQ7oYXA&oe=6B270D62',

        // Our Mission (shows the library illustration until you add a photo)
        'our-mission' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSKLdbgXhEgEUqRXBTo11EWtoaKkVbFnuvgkaUKCV3Vy5UFz71k7QKxyRbt&s=10',

        // What We Do (these show a picture from the site until you add a photo)
        'village-library' => 'https://scontent.fpnh10-1.fna.fbcdn.net/v/t39.30808-6/500136909_1030182942628573_8931598860083622242_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=103&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeHbK1978jPe_asdnEAyLcQtk4H66hzos-mTgfrqHOiz6e0mOPSrUEhkZLhMut3Jx51qnTfojyTP2-udoBfoBtdp&_nc_ohc=UABH7rfa3W0Q7kNvwGbUJ8A&_nc_oc=AdptzbG6Ka3pL66L3N2MccQofTyacIgyDhaobRlzWJOwysxuQNIb_ho6P_Gy_Fxdfmk&_nc_zt=23&_nc_ht=scontent.fpnh10-1.fna&_nc_gid=joJ-EHIyLZr6OyOCiNb2Zw&_nc_ss=7b3a8&oh=00_AQWj9Q7OOtxYVE5xayS2NfrdZ1QfNrA3ilHaW6Pg_WAU1g&oe=6B26D522',
        'school-books' => 'https://www.khmertimeskh.com/wp-content/uploads/2019/09/P7.-Top-2.jpg',
        'study-materials' => 'https://www.khmertimeskh.com/wp-content/uploads/2024/02/75600.jpg',

        // Get Involved
        'share-books' => 'https://naturalkhmerlanguage.wordpress.com/wp-content/uploads/2018/12/floating-garden-lowres-001.jpg?w=640',
        'give-study-materials' => 'https://scontent.fpnh5-3.fna.fbcdn.net/v/t39.30808-6/500136909_1030182942628573_8931598860083622242_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=103&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeHbK1978jPe_asdnEAyLcQtk4H66hzos-mTgfrqHOiz6e0mOPSrUEhkZLhMut3Jx51qnTfojyTP2-udoBfoBtdp&_nc_ohc=FsLQt2A-rf0Q7kNvwFvSw9p&_nc_oc=Adqic-neuvSG8fN8s2TZDHtUf1j-pWHNZVt15aWjAtlB_0GX0Tv4BYhId8taKnT4j6g&_nc_zt=23&_nc_ht=scontent.fpnh5-3.fna&_nc_gid=BLO4o0cLReItjKtXP0K8ew&_nc_ss=7b3a8&oh=00_AQWSYOR3pVOT8K5OoAC-RHNQLYHQd7RlRF0UKQqMQ7oYXA&oe=6B270D62',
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
