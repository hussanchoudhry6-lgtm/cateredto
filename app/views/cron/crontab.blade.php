00 * * * * {{$user}} cd {{$path}} && /usr/bin/php artisan startup:refresh --env={{$environment}}
01 * * * * {{$user}} cd {{$path}} && /usr/bin/php artisan weather:refresh --env={{$environment}}
02 * * * * {{$user}} cd {{$path}} && /usr/bin/php artisan lastmin:refresh --env={{$environment}}
 * * * * * {{$user}} cd {{$path}} && /usr/bin/php artisan changelog:apply --env={{$environment}}
