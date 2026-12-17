<?php

namespace UnitValues\Enums;

use UnitValues\MeasurementUnit;
use UnitValues\UnitType;

/**
 * Units of specific volume, backed by their canonical symbols.
 */
enum SpecificVolumeUnit: string implements MeasurementUnit
{
    use IsMeasurementUnit;

    case CubicMeterPerKilogram = 'm³/kg';
    case LiterPerKilogram = 'L/kg';
    case CubicCentimeterPerGram = 'cm³/g';
    case CubicFootPerPound = 'ft³/lb';

    public function type(): UnitType
    {
        return UnitType::SpecificVolume;
    }
}
