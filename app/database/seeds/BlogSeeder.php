<?php

class BlogSeeder extends Seeder
{
    public function run()
    {
        DB::table('fbf_blog_posts')->truncate();
        DB::table('cms_images')->truncate();
        DB::table('cms_image_post')->truncate();

        DB::exec(file_get_contents(app_path('database/data/blog.sql')));
    }
}
