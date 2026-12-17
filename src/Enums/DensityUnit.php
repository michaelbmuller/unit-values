<?php

namespace UnitValues\Enums;

use UnitValues\MeasurementUnit;
use UnitValues\UnitType;

/**
 * Units of density, backed by their canonical symbols.
 */
enum DensityUnit: string implements MeasurementUnit
{
    use IsMeasurementUnit;

    case KilogramPerCubicMeter = 'kg/m³';
    case GramPerCubicCentimeter = 'g/cm³';
    case GramPerLiter = 'g/L';
    case KilogramPerLiter = 'kg/L';
    case PoundPerCubicFoot = 'lb/ft³';
    case PoundPerGallon = 'lb/gal';

    public function type(): UnitType
    {
        return UnitType::Density;
    }
}
