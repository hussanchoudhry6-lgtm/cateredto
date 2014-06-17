<?php

namespace Designwerk\Common;

class ValidationException extends RuntimeException
{
    /**
     *
     * @var array
     */
    protected $messageList;


    /**
     *
     *
     * @param array From Validator->messages()->toArray()
     */
    public function __construct(array $messages)
    {
        parent::__construct('Validation failed.');
        $this->messageList = $messages;
    }

    /**
     *
     *
     * @return array The message list from the Validator message bag
     */
    public function getMessageList()
    {
        return $this->messageList;
    }
}
