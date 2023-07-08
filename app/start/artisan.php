<?php

/*
|--------------------------------------------------------------------------
| Register The Artisan Commands
|--------------------------------------------------------------------------
|
| Each available Artisan command must be registered with the console so
| that it is available to be called. We'll register every command so
| the console gets access to each of the command object instances.
|
*/

Artisan::add(new ApplyChangeLog());
Artisan::add(new RefreshLastMinuteSpecial());
Artisan::add(new RefreshWeather());
Artisan::add(new RefreshStartupInfo());
Artisan::add(new RenderCrontab());
Artisan::add(new RefreshProperties());
Artisan::add(new RefreshReviews());
Artisan::add(new RenderSitemap());
Artisan::add(new RenderSeoCsv());
Artisan::add(new RenderLastCommitHash());
Artisan::add(new MakeSnapshots);
Artisan::add(new MigrateEscapiaMapping);
Artisan::add(new UpdateAvailabilityCalendar);
