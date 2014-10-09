<?php

class ImageFileSeeder extends Seeder
{
    public function run()
    {
        $downloader = App::make('ImageDownloader');

        $downloader->ensureMainDir();
        $downloader->processPictures();
    }
}
