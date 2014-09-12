<?php

use Illuminate\Database\Eloquent\Collection;

class BaseController extends Controller
{
	/**
	 * Setup the layout used by the controller.
	 *
	 * @return void
	 */
	protected function setupLayout()
	{
		if ( ! is_null($this->layout))
		{
			$this->layout = View::make($this->layout);
		}
	}

	protected function truncateField(Collection $objects, $field, $maxLen)
	{
        foreach ($objects as $obj) {
            if (strlen($obj->$field) <= $maxLen) {
                continue;
            }

            for ($i = $maxLen - 1; $i >= 0; $i--) {
                if (!preg_match('/\s/', substr($obj->$field, $i, 1))) {
                	continue;
                }

            	$obj->$field = substr($obj->$field, 0, $i);
            	$obj->$field = preg_replace('/[^a-zA-Z0-9]*$/', '', $obj->$field);
            	$obj->$field .= '...';
            	break;
            }
        }
	}

    protected function setAppends(Collection $objects, array $appends)
    {
        foreach ($objects as $obj) {
            $obj->setAppends($appends);
        }
    }
}
