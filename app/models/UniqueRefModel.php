<?php

class UniqueRefModel extends Eloquent
{
    protected $uniqueKey;


    public function getUniqueRef()
    {
        if (!isset($this->uniqueKey)) {
            return '';
        }

        $ref = $sep = '';
        foreach ($this->uniqueKey as $field) {
            $ref .= $sep . $this->getAttribute($field);
            $sep = ':';
        }
        return $ref;
    }
}
