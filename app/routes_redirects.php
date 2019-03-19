<?php

$hash = '/#!/';

$redirects = [
    // Villas
    'crystal-seaview'                                       => 'crystal-seaview',
    'crystal-seaview/csvfloorplan'                          => 'crystal-seaview',

    'ebb-tide'                                              => 'ebb-tide',
    'ebb-tide/ebbtide-floorplan'                            => 'ebb-tide',

    'hakuna-matata'                                         => 'hakuna-matata',
    'hakuna-matata/hakuna-matate-floorplan2'                => 'hakuna-matata',

    'latitude'                                              => 'latitude',
    'latitude/amenities'                                    => 'latitude',
    'latitude/maps'                                         => 'latitude',
    'latitude/rates'                                        => 'latitude',
    'wp-content/uploads/Latitude-FloorPlan.jpeg'            => 'latitude',

    'sea-forever'                                           => 'sea-forever',
    'sea-forever/amenities'                                 => 'sea-forever',
    'sea-forever/sfrfloorplan'                              => 'sea-forever',

    'casa-mare'                                             => 'casa-mare',
    'casa-mare/maps'                                        => 'casa-mare',
    'casa-mare/reviews'                                     => 'casa-mare',

    'terrahawk'                                             => 'terrahawk',
    'terrahawk/trkfloorplan'                                => 'terrahawk',

    'hawks-nest'                                            => 'hawks-nest',
    'hawks-nest/hwkfloorplan'                               => 'hawks-nest',

    'beit-hawa'                                             => 'beit-hawa',
    'beit-hawa/beifloorplan'                                => 'beit-hawa',

    'villa-adagio'                                          => 'villa-adagio',

    'island-sun'                                            => 'island-sun',
    'island-sun/reviews'                                    => 'island-sun',
    'island-sun/isnfloorplan'                               => 'island-sun',

    'ti-moune'                                              => 'ti-moune',
    'ti-moune/rates'                                        => 'ti-moune',
    'ti-moune/maps'                                         => 'ti-moune',
    'ti-moune/tmnfloorplan'                                 => 'ti-moune',

    'colibri'                                               => 'colibri',
    'colibri/maps'                                          => 'colibri',
    'colibri/clbfloorplansmall'                             => 'colibri',

    'vista-caribe'                                          => 'vista-caribe',
    'vista-caribe/maps'                                     => 'vista-caribe',
    'vista-caribe/amenities'                                => 'vista-caribe',

    'avalon'                                                => 'avalon',
    'avalon/avlfloorplan'                                   => 'avalon',

    'solaris'                                               => 'solaris',
    'solaris/solfloorplan'                                  => 'solaris',

    'aurora'                                                => 'aurora',
    'aurora/aurfloorplan'                                   => 'aurora',

    'seagrass-cottage'                                      => 'sea-grass-cottage',
    'seagrass-cottage/srsfloorplan'                         => 'sea-grass-cottage',

    'beach-garden'                                          => 'beach-garden',
    'beach-garden/rates'                                    => 'beach-garden',
    'beach-garden/reviews'                                  => 'beach-garden',
    'beach-garden/maps'                                     => 'beach-garden',
    'beach-garden/beach-garden-floor-plan'                  => 'beach-garden',

    'villa-anansi'                                          => 'villa-anansi',
    'villa-anansi/vnsfloorplan'                             => 'villa-anansi',

    'esprit'                                                => 'espirit',
    'esprit/espfloorplan'                                   => 'espirit',

    'chateau-la-tete-rouge'                                 => 'chateau-la-tete-rouge',
    'chateau-la-tete-rouge/ltrfloorplan'                    => 'chateau-la-tete-rouge',

    'kallaloo'                                              => 'kallaloo',
    'kallaloo/kllfloorplan'                                 => 'kallaloo',

    'morningside-villa'                                     => 'morningside-villa',
    'morningside-villa/msvfloorplan'                        => 'morningside-villa',

    'villa-maria'                                           => 'villa-maria',
    'villa-maria/vmafloorplan'                              => 'villa-maria',

    'altagracia'                                            => 'altagracia',
    'altagracia/altfloorplan'                               => 'altagracia',

    'stone-court'                                           => 'stone-court',

    'sunset-beach'                                          => 'sunset-beach',
    'sunset-beach/ssbfloorplan'                             => 'sunset-beach',

    'francis-bay-estate'                                    => 'francis-bay-estate',
    'francis-bay-estate/francis-bay-floorplan'              => 'francis-bay-estate',

    'coral-cove'                                            => 'coral-cove',
    'coral-cove/crlfloorplan'                               => 'coral-cove',

    'spellbound'                                            => 'spellbound',
    'spellbound/splfloorplan'                               => 'spellbound',

    'mango-bay'                                             => 'mango-bay',
    'mango-bay/mbyfloorplan'                                => 'mango-bay',

    'villa-lantano'                                         => 'villa-lantano',

    'caneel-trailside'                                      => 'caneel-trailside-cottage',
    'caneel-trailside/reviews'                              => 'caneel-trailside-cottage',

    'villa-panache'                                         => 'villa-panache',
    'villa-panache/vpnfloorplan'                            => 'villa-panache',

    'blue-tang'                                             => 'blue-tang',
    'wp-content/uploads/Blue-Tang-FloorPlan-6.2.2014.jpg'   => 'blue-tang',

    'casa-coram-deo'                                        => 'casa-coram-deo',
    'casa-coram-deo/casa-coram-deo-floor-plan-2'            => 'casa-coram-deo',

    'coqui'                                                 => 'coqui',
    'coqui/coqui-floorplan2'                                => 'coqui',

    'hummingbird-hill'                                      => 'hummingbird',
    'hummingbird-hill/hmhfloorplan'                         => 'hummingbird',

    'la-bella-vita'                                         => 'la-bella-vita',
    'la-bella-vita/la-bella-vita-floorplan'                 => 'la-bella-vita',

    'le-virage'                                             => 'southern-breeze',
    'le-virage/lvrfloorplan'                                => 'southern-breeze',

    'mojo-rising'                                           => 'mojo-rising',

    'vida-de-mar'                                           => 'vida-de-mar',
    'vida-de-mar/vdmfloorplan'                              => 'vida-de-mar',

    'water-cliff'                                           => 'water-cliff',
    'water-cliff/water-cliff-floor-plan-4-18-2012'          => 'water-cliff',


    // Pages
    'about-st-john'            => 'about/about-st-john',
    'reservation-policies'     => 'about/reservation-policies',


    // Archived blogs
    '2013/*'                   => 'blog',
    '2014/*'                   => 'blog',


    //
    'villas'                   => 'villas',
    'villas/*'                 => 'villas',
    'villa-locations'          => 'villas/map',
    'specials'                 => 'specials',
    'blog'                     => 'blog',
    'contact-us'               => 'contact',

    'blog_posts/hiking-st-john-the-reef-bay-trail' => 'blog/hiking-st-john-the-bay-reef-trail',

    // No longer exist
    'availability'                                => 'villas',
    'villa-amenities'                             => '',
    'site_pages/Vacation_Property_Management.htm' => '',
];

foreach ($redirects as $old => $new) {
    Route::get($old, function() use ($hash, $new)
    {
        return Redirect::to($hash . $new, 301);
    });
};


////
// Catch blog slugs and categories
Route::get('blog_posts/{slug}', function($slug) use ($hash)
{
    return Redirect::to($hash . "blog/$slug", 301);
})
->where('slug', '.*');

Route::get('blog_cat/{slug}', function($slug) use ($hash)
{
    return Redirect::to($hash . "blog/search?page=1&category=$slug", 301);
})
->where('slug', '.*');


////
// Catch all redirect to homepage
Route::get('{any}', function()
{
    if (Request::ajax()) {
        return Response::error('404');
    }
    else {
        return Redirect::to('/', 301);
    }
})->where('any', '.*');
