@servers(['dev' => 'dw-app-dv-01.designwerk.co.uk', 'live' => 'dw-app-lv-01.designwerk.co.uk'])

@setup
    $project = 'Catered To';
@endsetup

@task('deploy-live', ['on' => 'live'])
    sudo su -
    cd /var/www/cateredto.designwerkusa.com

    git fetch
    git checkout origin/master
    chown -R cateredto:cateredto app/storage public/uploads public/images/villas
    rm -rf app/storage/views/*

    /usr/local/bin/composer self-update
    composer dumpautoload
    composer update
    composer dumpautoload
    chown -R cateredto:cateredto app/storage public/uploads public/images/villas

    npm update -g bower
    bower update --allow-root

    php artisan migrate --env=production
    php artisan crontab:render cateredto /var/www/cateredto.designwerkusa.com production > /etc/cron.d/cateredto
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
