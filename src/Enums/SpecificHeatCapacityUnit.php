<?php

namespace UnitValues\Enums;

use UnitValues\MeasurementUnit;
use UnitValues\UnitType;

/**
 * Units of specific heat capacity, backed by their canonical symbols.
 */
enum SpecificHeatCapacityUnit: string implements MeasurementUnit
{
    use IsMeasurementUnit;

    case KilojoulePerKilogramKelvin = 'kJ/(kg·K)';
    case JoulePerKilogramKelvin = 'J/(kg·K)';
    case BtuPerPoundFahrenheit = 'Btu/(lb·°F)';
    case KilocaloriePerKilogramKelvin = 'kcal/(kg·K)';
    case CaloriePerGramKelvin = 'cal/(g·K)';

    public function type(): UnitType
    {
        return UnitType::SpecificHeatCapacity;
    }
}
