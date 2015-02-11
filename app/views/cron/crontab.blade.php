00 * * * * {{$user}} cd {{$path}} && /usr/bin/php artisan startup:refresh --env={{$environment}}
00 01 * * * {{$user}} cd {{$path}} && /usr/bin/php artisan reviews:refresh --env={{$environment}}
01 * * * * {{$user}} cd {{$path}} && /usr/bin/php artisan weather:refresh --env={{$environment}}
02 * * * * {{$user}} cd {{$path}} && /usr/bin/php artisan lastmin:refresh --env={{$environment}}
 * * * * * {{$user}} cd {{$path}} && /usr/bin/php artisan changelog:apply --env={{$environment}}
05 0 * * 1 {{$user}} cd {{$path}} && /usr/bin/phantomjs makeSnapshots.js
