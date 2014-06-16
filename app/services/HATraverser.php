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

    public function processObjects(stdClass $objectList)
    {
        $objects = array();
        foreach ($objectList as $class => $list) {

            if (substr($class, 0, 3) != 'cls') {
                exit("Unexpected object list class [$class].");
            }

            $class = substr($class, 3);
            if (!class_exists($class)) {
                exit("Unknown class [$class].");
            }


            if (!is_array($list)) {
                $list = array($list);
            }

            foreach ($list as $data) {
                $obj = new $class();
                $this->processData($obj, $data);
                $objects[] = $obj;
            }
        }
        return $objects;
    }

    public function processData($obj, $data)
    {
        $relations = array();

        foreach ($data as $field => $value) {

            if (substr($field, 0, 3) == 'arr') {
                $name = lcfirst(substr($field, 3));
                $relations[$name] = $this->processObjects($value);
            }
            else {
                $obj->$field = $value;
            }
        }

        $obj->save();
        foreach ($relations as $name => $list) {
            if (empty($list)) {
                continue;
            }
            $obj->$name()->saveMany($list);
        }

        return $obj;
    }
}
