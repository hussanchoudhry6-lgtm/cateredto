<?php

namespace Designwerk\Stability;

use \Eloquent;

class CircuitBreaker extends Eloquent
{
    public $timestamps = false;

    /**
     * Increments the counters on any circuit breakers that match the specified service and exception.
     * @param string $service
     * @param Exception $exception
     */
    public static function trigger($service, $exception)
    {
        $breakers = self::where('service', $service)->get();
        foreach ($breakers as $cb) {

            if (!$cb->isMatch($exception)) {
                continue;
            }

            $cb->hit();
        }
    }

    /**
     * Determins whether the specified service is currently being treated as unavailable.
     * @param string $service
     * @return boolean True if the service has any circuit breakers that have been tripped, false otherwise.
     */
    public static function isDown($service) {
        $count = self::query()
                ->where('service', $service)
                ->where('count', '>=', 'max')
                ->count();

        return $count > 0;
    }

    /**
     * Determins whether the given exception matches this circuit breaker
     * @param Exception $exception
     * @return boolean True if the exception is a subclass of the circuit breaker's excepetion, false otherwise.
     *      If the circuit breaker has a code or message then this much also match the exception.
     *      If the code matches then the message is ignored.
     *      The circuit breakers's message is treated as regular expression.
     */
    protected function isMatch($exception) {
        if (!is_subclass_of($exception, $this->attributes['exception'])) {
            return false;
        }

        if (!empty($this->attributes['code'])) {
            return $exception->getCode() == $this->attributes['code'];
        }

        if (!empty($this->attributes['message'])) {
            return preg_match($this->attributes['message'], $exception->getMessage());
        }

        return true;
    }

    /**
     *
     */
    protected function hit()
    {
        self::where('id', $this->attributes['id'])
            ->update(array('count' => 'count + 1', 'incremented_at' => 'now()'));
    }

    /**
     *
     */
    protected function relax()
    {

    }

    /**
     *
     */
    protected function reset()
    {

    }
}
