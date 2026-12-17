<?php

namespace UnitValues\Enums;

use UnitValues\MeasurementUnit;
use UnitValues\UnitType;

/**
 * Units of specific energy, backed by their canonical symbols.
 */
enum SpecificEnergyUnit: string implements MeasurementUnit
{
    use IsMeasurementUnit;

    case KilojoulePerKilogram = 'kJ/kg';
    case JoulePerKilogram = 'J/kg';
    case MegajoulePerKilogram = 'MJ/kg';
    case BtuPerPound = 'Btu/lb';
    case KilocaloriePerKilogram = 'kcal/kg';
    case CaloriePerGram = 'cal/g';
    case KilowattHourPerKilogram = 'kWh/kg';

    public function type(): UnitType
    {
        return UnitType::SpecificEnergy;
    }
}
