<?php

class ValidationException extends RuntimeException
{
    protected $messageList;


    public function __construct(array $messages)
    {
        parent::__construct('Validation failed.');
        $this->messageList = $messages;
    }

    public function getMessageList()
    {
        return $this->messageList;
    }
}
