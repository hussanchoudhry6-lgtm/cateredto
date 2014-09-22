@servers(['dev' => 'dev.cateredto.designwerk.co.uk'])

@setup
    $project = 'Catered To';
@endsetup

@task('deploy-dev', ['on' => 'dev'])
    sudo su -
    cd /var/www/dev.cateredto.designwerk.co.uk

    git fetch
    git checkout origin/develop
    chown -R cateredto-dev:cateredto-dev app/storage
    chown -R cateredto-dev:cateredto-dev public/uploads

    /usr/local/bin/composer self-update
    composer dumpautoload
    composer update
    composer dumpautoload
    bower update --allow-root

    php artisan migrate --seed --env=development
    php artisan crontab:render cateredto /var/www/local/cateredto development > /etc/cron.d/dev.cateredto
@endtask

@task('deploy-dev-rebuild', ['on' => 'dev'])
    sudo su -
    cd /var/www/dev.cateredto.designwerk.co.uk

    php artisan migrate:reset --env=development

    git fetch
    git checkout origin/develop
    chown -R cateredto-dev:cateredto-dev app/storage
    chown -R cateredto-dev:cateredto-dev public/uploads

    /usr/local/bin/composer self-update
    composer dumpautoload
    composer update
    composer dumpautoload
    bower update --allow-root

    php artisan migrate --seed --env=development
    php artisan crontab:render cateredto /var/www/local/cateredto development > /etc/cron.d/dev.cateredto
@endtask

@after
    @hipchat('1000e04fe10bab3a30bd04d668d131', 'Remote Tasks', 'Envoy', "[$task] ran for project [$project]")
@endafter
