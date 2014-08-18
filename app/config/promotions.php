<?php

return array(

    'last_minute' => array(

        'auto' => true,
        'code' => 'LASTMIN',
        'applicable' => function(Booking $booking)
        {
            $checkin = date_create_from_format($booking->strCheckIn, 'm/d/Y');

            $lastMinCutoff = new DateTime();
            $lastMinCutoff->add(new DateInterval('P38D'));

            return $checkin < $lastMinCutoff;
        },

    ),

);
