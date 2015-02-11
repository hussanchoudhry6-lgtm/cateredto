<?php

use Illuminate\Database\Eloquent\Collection;

class HATraverser
{
    protected $schema = array();
    protected $logCallback;


    public function setLog(callable $callback)
    {
        $this->logCallback = $callback;
    }

    protected function log($msg)
    {
        if ($this->logCallback) {
            call_user_func($this->logCallback, $msg);
        }
        else {
            //echo $msg . PHP_EOL;
        }
    }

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

    public function processObjects(stdClass $objectList, Eloquent $parent=null, $relation=null, $existing=array())
    {
        foreach ($objectList as $class => $list) {

            if (substr($class, 0, 3) != 'cls') {
                if ($class == 'string' && $relation == 'attributes') {
                    // Hack to download amenities
                    $class = 'clsAmenity';
                    $list = $this->convertToAmenityList($list);
                }
                else {
                    continue;
                }
            }

            $class = substr($class, 3);
            if (!class_exists($class)) {
                $this->log("Unknown class [$class].");
                continue;
            }

            $keep = array();
            if (!empty($existing)) {
                // $this->log('Existing: ' . print_r(array_keys($existing), true));
            }

            if (!is_array($list)) {
                $list = array($list);
            }

            foreach ($list as $data) {
                $obj = new $class();
                $this->processData($obj, $data);

                try {
                    if ($parent) {

                        // find the relation and set the foreign key on the child
                        $rel = $parent->$relation();
                        $obj->setAttribute($rel->getPlainForeignKey(), $rel->getParentKey());
                        $ref = is_subclass_of($obj, 'UniqueRefModel') ? $obj->getUniqueRef() : null;

                        if (isset($existing[$ref])) {
                            $existingObj = $existing[$ref];

                            $changed = false;
                            $keep[$ref] = true;
                            foreach ($obj->toArray() as $field => $value) {
                                if ($existingObj->$field != $value && !in_array($field, array('show_on_homepage', 'show_on_property'))) {
                                    $this->log("Changing [$field] from [{$existingObj->$field}] to [$value].");
                                    $existingObj->$field = $value;
                                    $changed = true;
                                }
                            }
                            if ($changed) {
                                $this->log("Updating existing object of class [$class] ref [$ref]");
                                $existingObj->save();
                            }
                        } else {
                            $this->log("Creating related object of class [$class]");
                            $rel->save($obj);
                        }
                    } else {
                        $this->log("Creating solo object of class [$class]");
                        $obj->save();
                    }
                }
                catch (Illuminate\Database\QueryException $ex) {
                    if (strpos($ex->getMessage(), 'Duplicate entry') !== false) {
                        $this->log("Ignoring duplicate entry of class [$class] ref [$ref]");
                        continue;
                    } else {
                        throw $ex;
                    }
                }

                $this->processRelations($obj, $data);
            }

            foreach ($existing as $existingObj) {
                $ref = $existingObj->getUniqueRef();
                if (empty($keep[$ref])) {
                    $existingObj->delete();
                }
            }
        }
    }

    public function processData($obj, $data)
    {
        foreach ($data as $field => $value) {
            if (substr($field, 0, 3) == 'arr' || is_array($value) || is_object($value)) {
                continue;
            }

            if ($obj->isFillable($field)) {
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

    public function updateRelations($obj, $data)
    {
        foreach ($data as $field => $value) {
            if (substr($field, 0, 3) == 'arr') {
                $name = lcfirst(substr($field, 3));

                if (!method_exists($obj, $name)) {
                    $this->log("Relation doesn't exist [" . get_class($obj) . "->$name]");
                    continue;
                }

                $this->log("Relation [" . get_class($obj) . "->$name]");
                $existing = $obj->$name;
                if (!empty($existing)) {
                    $existing = $this->indexedList($existing);
                }

                $this->processObjects($value, $obj, $name, $existing);
            }
        }
    }

    protected function indexedList(Collection $models)
    {
        $list = array();
        foreach ($models as $m) {
            $ref = $m->getUniqueRef();
            $list[$ref] = $m;
        }
        return $list;
    }

    protected function convertToAmenityList($list)
    {
        $oldList = $list;
        $list = array();
        if (!is_array($oldList)) {
            $oldList = [$oldList];
        }

        foreach ($oldList as $name) {
            $am = new stdClass();
            $am->strName = $name;
            $list[] = $am;
        }

        return $list;
    }
}
