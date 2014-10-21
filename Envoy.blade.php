@servers(['dev' => 'dw-app-dv-01.designwerk.co.uk', 'live' => 'cateredt@cateredto.com'])

@setup
    $project = 'Catered To';
@endsetup

@task('deploy-live', ['on' => 'live'])
    cd www/production

    git fetch
    git checkout origin/master
    rm -rf app/storage/views/*

    php composer.phar self-update
    php composer.phar dumpautoload
    php composer.phar update --no-dev
    php composer.phar dumpautoload
    rm -rf app/storage/views/*

    bower update
    rm -rf app/storage/views/*

    php artisan migrate --env=production
    php artisan lastcommit:render > public/version.txt
@endtask

@task('deploy-dev', ['on' => 'dev'])
    sudo su -
    cd /var/www/dev.cateredto.designwerk.co.uk

    git fetch
    git checkout origin/develop
    chown -R cateredto-dev:cateredto-dev app/storage public/uploads public/images/villas

    /usr/local/bin/composer self-update
    composer dumpautoload
    composer update
    composer dumpautoload
    chown -R cateredto-dev:cateredto-dev app/storage public/uploads public/images/villas

    npm update -g bower
    bower update --allow-root

    php artisan migrate --env=development
    php artisan crontab:render cateredto-dev /var/www/dev.cateredto.designwerk.co.uk development > /etc/cron.d/dev.cateredto
@endtask

@task('deploy-dev-rebuild', ['on' => 'dev'])
    sudo su -
    cd /var/www/dev.cateredto.designwerk.co.uk

    php artisan migrate:reset --env=development

    git fetch
    git checkout origin/develop
    chown -R cateredto-dev:cateredto-dev app/storage public/uploads public/images/villas

    /usr/local/bin/composer self-update
    composer dumpautoload
    composer update
    composer dumpautoload
    chown -R cateredto-dev:cateredto-dev app/storage public/uploads public/images/villas

    npm update -g bower
    bower update --allow-root

    php artisan migrate --seed --env=development
    php artisan crontab:render cateredto-dev /var/www/dev.cateredto.designwerk.co.uk development > /etc/cron.d/dev.cateredto
@endtask

@after
    @hipchat('1000e04fe10bab3a30bd04d668d131', 'Remote Tasks', 'Envoy', "[$task] ran for project [$project]")
@endafter
