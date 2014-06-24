<?php

use Illuminate\Database\Eloquent\Collection;

class HATraverser
{
    protected $schema = array();


    public function schema()
    {
        $response = HA::getPropertyIndexes();
        $indexes = $response->clsPropIndex;
        $response = HA::describeProperties($indexes);
        $this->processClass($response);
        return $this->schema;
    }

    public function seed()
    {
        $response = HA::getPropertyIndexes();
        $indexes = $response->clsPropIndex;
        $response = HA::describeProperties($indexes);
        $this->processObjects($response);
    }

    protected function processClass(stdClass $objectList)
    {
        foreach ($objectList as $class => $list) {

            if (substr($class, 0, 3) != 'cls') {
                exit("Unexpected object list class [$class].");
            }

            $class = substr($class, 3);

            if (!is_array($list)) {
                $list = array($list);
            }

            foreach ($list as $item) {
                foreach ($item as $field => $value) {

                    if (substr($field, 0, 3) == 'arr') {
                        $this->processClass($value);
                    } else {
                        $this->schema[$class][$field] = $field;
                    }
                }
            }
        }
    }

    public function processObjects(stdClass $objectList, Eloquent $parent=null, $relation=null)
    {
        foreach ($objectList as $class => $list) {

            if (substr($class, 0, 3) != 'cls') {
                exit("Unexpected object list class [$class].");
            }

            $class = substr($class, 3);
            if (!class_exists($class)) {
                echo "Unknown class [$class].";
                continue;
            }


            if (!is_array($list)) {
                $list = array($list);
            }

            foreach ($list as $data) {
                $obj = new $class();
                $this->processData($obj, $data);

                if ($parent) {
                    $parent->$relation()->save($obj);
                } else {
                    $obj->save();
                }

                $this->processRelations($obj, $data);
            }
        }
    }

    public function processData($obj, $data)
    {
        foreach ($data as $field => $value) {
            if (substr($field, 0, 3) != 'arr') {
                $obj->$field = $value;
            }
        }
    }

    public function processRelations($obj, $data)
    {
        foreach ($data as $field => $value) {
            if (substr($field, 0, 3) == 'arr') {
                $name = lcfirst(substr($field, 3));
                $this->processObjects($value, $obj, $name);
            }
        }
    }
}
