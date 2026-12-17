<?php

namespace App\Constants;

class TopupProvider
{
    public const FREEFIRE = 'FreeFire';

    public const OPTIONS = [
        self::FREEFIRE => 'Free Fire',
    ];

    public const PRODUCTVARIATIONS = [
        '25' => '25 Diamond',
        '50' => '50 Diamond',
        '115' => '115 Diamond',
        '240' => '240 Diamond',
        '610' => '610 Diamond',
        '1240' => '1240 Diamond',
        '2530' => '2530 Diamond',
        '161' => 'Weekly Membership',
        '800' => 'Monthly Membership',
    ];
}
