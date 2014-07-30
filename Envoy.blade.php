@servers(['dev' => 'dev.cateredto.designwerk.co.uk'])

@setup
    $project = 'Catered To';
@endsetup

@task('deploy-dev', ['on' => 'dev'])
    sudo su -
    cd /var/www/cateredto.dev
    git checkout origin/develop
    composer dumpautoload
    chown -R www-data:www-data app/storage
    composer update
    bower update --allow-root
    composer dumpautoload
    php artisan migrate --env=dev
@endtask

@after
    @hipchat('1000e04fe10bab3a30bd04d668d131', 'Remote Tasks', 'Envoy', "[$task] ran for project [$project]")
@endafter
