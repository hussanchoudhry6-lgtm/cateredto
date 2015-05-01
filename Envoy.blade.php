@servers(['dev' => 'dev.cateredto.com', 'live' => 'cateredt@cateredto.com'])

@setup
    $project = 'Catered To';
@endsetup

@task('deploy-live', ['on' => 'live'])
    cd www/production

    php composer.phar self-update
    git fetch

    git checkout .
    git checkout origin/master
    rm -rf app/storage/views/*

    php composer.phar install --no-dev
    bower install -F -p &

    php artisan --env=production clear-compiled
    php artisan --env=production dump-autoload

    php artisan --env=production migrate --force
    php artisan --env=production lastcommit:render > public/version.txt
    php artisan --env=production properties:refresh  &

    rm -rf app/storage/views/*
    
@endtask

@task('deploy-prelive', ['on' => 'live'])

    cd www/prelive

    php composer.phar self-update
    git fetch

    git checkout .
    git checkout origin/master
    rm -rf app/storage/views/*

    echo 'prelive' > .env.php

    php composer.phar install
    bower install -F -p &

    php artisan --env=prelive clear-compiled
    php artisan --env=prelive dump-autoload

    php artisan --env=prelive migrate --force
    php artisan --env=prelive lastcommit:render > public/version.txt
    php artisan --env=prelive properties:refresh  &

    rm -rf app/storage/views/*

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
