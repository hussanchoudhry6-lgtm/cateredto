# To install put this in your composer.json

	"repositories": [
		{
			"type": "vcs",
			"url": "git@bitbucket.org:designwerk/laravel-commons.git"
		}
	],

	"require": {
		"designwerk/laravel-commons": "1.*"
	},

# Recommend you also add the following line to your app/start/global.php

* This works well with angular commons, ErrorHandler


	App::error(function(Designwerk\Common\AlertException $ex, $code)
	{
    	return Response::json(array(
        	'alert' => $ex->getMessage(),
    	), 500);
	});

	App::error(function(Designwerk\Common\ValidationException $ex, $code)
	{
    	return Response::json(array(
        	'validation' => $ex->getMessageList(),
    	), 422);
	});