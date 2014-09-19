<?php

class TestCase extends Illuminate\Foundation\Testing\TestCase {

	protected $env = 'testing';

	/**
	 * Creates the application.
	 *
	 * @return \Symfony\Component\HttpKernel\HttpKernelInterface
	 */
	public function createApplication()
	{
		$unitTesting = true;

		$testEnvironment = $this->env;

		return require __DIR__.'/../../bootstrap/start.php';
	}

	/**
	 * Default preparation for each test
	 *
	 */
	public function setUp()
	{
	    parent::setUp(); // Don't forget this!

	    $this->prepareForTests();
	}

	/**
	 * Migrates the database and set the mailer to 'pretend'.
	 * This will cause the tests to run quickly.
	 *
	 */
	private function prepareForTests()
	{
	    Artisan::call('migrate');
	    Mail::pretend(true);
	}

}
