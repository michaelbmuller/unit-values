<?php

namespace UnitValues\Enums;

use UnitValues\MeasurementUnit;
use UnitValues\UnitType;

/**
 * Units of pressure, backed by their canonical symbols.
 */
enum PressureUnit: string implements MeasurementUnit
{
    use IsMeasurementUnit;

    case Megapascal = 'MPa';
    case Pascal = 'Pa';
    case Hectopascal = 'hPa';
    case Kilopascal = 'kPa';
    case Gigapascal = 'GPa';
    case Bar = 'bar';
    case Millibar = 'mbar';
    case BarGauge = 'barg';
    case Atmosphere = 'atm';
    case PsiAbsolute = 'psia';
    case PsiGauge = 'psig';
    case KilogramForcePerSquareCentimeter = 'kgf/cm²';
    case Torr = 'Torr';
    case MillimeterOfMercury = 'mmHg';
    case InchOfMercury = 'inHg';

    public function type(): UnitType
    {
        return UnitType::Pressure;
    }
}
