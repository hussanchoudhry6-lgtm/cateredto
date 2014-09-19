<?php

class ApiGetTest extends TestCase
{
	// protected $env = null;


	protected function check($route)
	{
		$crawler = $this->client->request('GET', $route);

		$this->assertTrue($this->client->getResponse()->isOk());
	}

	public function testRoutes()
	{
		$this->check('/properties');
		$this->check('/specials');
		$this->check('/posts');
		$this->check('/categories');
		$this->check('/pages');
		$this->check('/reviews');
	}

}
