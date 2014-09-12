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

}
