<?php

namespace UnitValues\Enums;

use UnitValues\MeasurementUnit;
use UnitValues\UnitType;

/**
 * Units of temperature, backed by their canonical symbols.
 */
enum TemperatureUnit: string implements MeasurementUnit
{
    use IsMeasurementUnit;

    case Kelvin = 'K';
    case Celsius = '°C';
    case Fahrenheit = '°F';
    case Rankine = '°R';

    public function type(): UnitType
    {
        return UnitType::Temperature;
    }
}
