<?php

class BlogSeeder extends Seeder
{
    public function run()
    {
        DB::table('fbf_blog_posts')->truncate();
        DB::table('cms_images')->truncate();
        DB::table('cms_image_post')->truncate();

        $host = Config::get('database.connections.mysql.host');
        $database = Config::get('database.connections.mysql.database');
        $user = Config::get('database.connections.mysql.username');
        $pass = Config::get('database.connections.mysql.password');

        exec("mysql -h$host -u$user -p$pass $database < " . app_path('database/data/blog.sql'));
    }
}
