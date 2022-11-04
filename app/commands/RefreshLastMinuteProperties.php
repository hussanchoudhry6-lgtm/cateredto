<?php

use Indatus\Dispatcher\Scheduling\ScheduledCommand;
use Indatus\Dispatcher\Scheduling\Schedulable;
use Indatus\Dispatcher\Drivers\Cron\Scheduler;

class RefreshLastMinuteSpecial extends ScheduledCommand {

    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'lastmin:refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Find properties with no booking in the next 30 days and associate them with the Last Minute special.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function fire()
    {

        $special = Special::where('coupon', Config::get('cms.specials.last_minute'))->first();
        if (!$special) {
            echo 'No special with coupon [' . Config::get('cms.specials.last_minute') . '].' . PHP_EOL;
            return;
        }

        // Update valid dates
        $today = date('Y-m-d');
        $nextMonth = new DateTime();
        $nextMonth->add(new DateInterval('P30D'));
        $tomorrow = new DateTime();
        $tomorrow->add(new DateInterval('P1D'));
        $special->book_from = $today;
        $special->book_thru = $tomorrow->format('Y-m-d');
        $special->arrival_from = $today;
        $special->arrival_thru = $nextMonth->format('Y-m-d');
        $special->save();

        // Refresh applicable properties
        $list = $this->getPropertiesWithAvail($special->arrival_from, $special->arrival_thru);


        $excludePropIDs = [67, 61, 8];
        $filteredProps = [];
        for ($x = 0; $x < count($list); $x++) {
            if (!in_array($list[$x], $excludePropIDs)) {
                $filteredProps[] = $list[$x];
            }
        }

        $special->properties()->sync($filteredProps);
    }

    /**
     * Find properties with no bookings within the $start $stop
     */
    protected function getPropertiesWithNoBookings($start, $stop)
    {
		return Property::whereHas('nonAvailDates', function($query) use ($start, $stop)
        {
                    $query->where('dtToDate', '>=', $start)
                            ->where('dtFromDate', '<=', $stop);

                }, '=', 0)->get();
    }

    /**
     * Find properties with atleast a $interval bookable period within the $start $stop
     */
    protected function getPropertiesWithAvail($start, $stop, $interval = 'P5D')
    {
		$list = Property::with(['nonAvailDates' => function($query) use ($start, $stop)
		{
                        $query->where('dtToDate', '>=', $start)
                                ->where('dtFromDate', '<=', $stop)
                                ->orderBy('dtFromDate');

                    }])->get();

        $newList = [];
        foreach ($list as $prop) {
            $last = $start;
            foreach ($prop->nonAvailDates as $booking) {
                $dt = new DateTime($booking->dtFromDate);
                $dt->sub(new DateInterval($interval));

                if ($dt->format('Y-m-d') > $last) {
                    $newList[] = $prop->id;
                    continue 2;
                }

                $last = $booking->dtToDate;
            }

            $dt = new DateTime($last);
            $dt->add(new DateInterval($interval));
            if ($dt->format('Y-m-d') < $stop) {
                $newList[] = $prop->id;
            }
        }

        return $newList;
    }

    /**
     * When a command should run
     *
     * @param Scheduler $scheduler
     * @return \Indatus\Dispatcher\Scheduling\Schedulable
     */
    public function schedule(Schedulable $scheduler)
    {
        return $scheduler->minutes(1);
    }

}
