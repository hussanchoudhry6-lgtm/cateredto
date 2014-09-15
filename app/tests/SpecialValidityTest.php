<?php

class SepcialValidityTest extends TestCase
{
    const PROP = 0;
    const BOOK = 1;
    const ARRIVE = 2;
    const EXPECT = 3;


    public function mySpecial()
    {
        $s = new Special([
            'all_properties' => false,
            'book_from' => '2014-09-15',
            'book_thru' => '2014-09-16',
            'arrival_from' => '2014-09-15',
            'arrival_thru' => '2014-10-15',
        ]);

        $prop = new Property();
        $prop->id = 3;
        $s->properties =[$prop];

        return $s;
    }

    public function testLastMinSpecial()
    {
        $s = $this->mySpecial();
        $data = [
            [3, '2014-09-15', '2014-10-04', true], // valid
            [3, '2014-09-16', '2014-10-15', true], // boundry
            [3, '2014-09-15', '2014-09-15', true], // boundry
            [1, '2014-09-15', '2014-09-15', false], // invalid property
            [4, '2014-09-15', '2014-09-15', false], // invalid property
            [3, '2014-09-14', '2014-09-15', false], // early book date
            [3, '2014-09-17', '2014-09-15', false], // late book date
            [3, '2014-09-15', '2014-09-14', false], // early arrive date
            [3, '2014-09-15', '2014-10-16', false], // late arrive date
        ];

        foreach ($data as $d) {
            $reason = $s->invalidReason($d[self::PROP], new Datetime($d[self::BOOK]), new Datetime($d[self::ARRIVE]));
            $valid = !$reason;
            $this->assertEquals($valid, $d[self::EXPECT]);
        }
    }

    public function testAllPropertySpecial()
    {
        $s = $this->mySpecial();
        $s->all_properties = true;

        $reason = $s->invalidReason(7, new Datetime('2014-09-15'), new Datetime('2014-10-04'));
        $valid = !$reason;
        $this->assertTrue($valid);
    }
}
