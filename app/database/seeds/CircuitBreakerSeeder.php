<?php

class CircuitBreakerSeeder extends Seeder
{
    public function run()
    {
        DB::table('circuit_breakers')->truncate();
        DB::table('circuit_breakers')->insert(array(
            array(
                'service' => 'ISI Link',
                'exception' => 'Exception',
                'message' => '',
                'max' => 5,
                'decrement_delay' => 30,
                'reset_delay' => 60,
            ),
            array(
                'service' => 'ISI Link',
                'exception' => 'SoapFault',
                'message' => '',
                'max' => 3,
                'decrement_delay' => 30,
                'reset_delay' => 60,
            ),
            array(
                'service' => 'Catered To',
                'exception' => 'Exception',
                'message' => '',
                'max' => 5,
                'decrement_delay' => 30,
                'reset_delay' => 60,
            ),
            array(
                'service' => 'Catered To',
                'exception' => 'SoapFault',
                'message' => '',
                'max' => 3,
                'decrement_delay' => 30,
                'reset_delay' => 60,
            ),
            array(
                'service' => 'Catered To',
                'exception' => 'SoapFault',
                'message' => "/^Error:COID '\d+' is not Connected to ISILink$/",
                'max' => 1,
                'decrement_delay' => 30,
                'reset_delay' => 60,
            ),
        ));
    }
}
