<?php

namespace UnitValues\Enums;

use UnitValues\MeasurementUnit;
use UnitValues\UnitType;

/**
 * Units of speed, backed by their canonical symbols.
 */
enum SpeedUnit: string implements MeasurementUnit
{
    use IsMeasurementUnit;

    case MeterPerSecond = 'm/s';
    case KilometerPerHour = 'km/h';
    case FootPerSecond = 'ft/s';
    case MilePerHour = 'mph';
    case Knot = 'kn';

    public function type(): UnitType
    {
        return UnitType::Speed;
    }
}
