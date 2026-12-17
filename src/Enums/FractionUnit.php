<?php

namespace UnitValues\Enums;

use UnitValues\MeasurementUnit;
use UnitValues\UnitType;

/**
 * Units of fraction, backed by their canonical symbols.
 */
enum FractionUnit: string implements MeasurementUnit
{
    use IsMeasurementUnit;

    case Fraction = 'fraction';
    case Percent = '%';

    public function type(): UnitType
    {
        return UnitType::Fraction;
    }
}
