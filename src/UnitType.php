<?php

namespace UnitValues;

use UnitValues\Enums\DensityUnit;
use UnitValues\Enums\FractionUnit;
use UnitValues\Enums\PressureUnit;
use UnitValues\Enums\SpecificEnergyUnit;
use UnitValues\Enums\SpecificEntropyUnit;
use UnitValues\Enums\SpecificHeatCapacityUnit;
use UnitValues\Enums\SpecificVolumeUnit;
use UnitValues\Enums\SpeedUnit;
use UnitValues\Enums\TemperatureUnit;
use UnitValues\Exceptions\UnitTypeMismatchException;
use UnitValues\Exceptions\UnknownUnitException;

/**
 * The kinds of quantity a unit can measure, covering every IAPWS-IF97 input and result.
 *
 * Specific entropy and specific heat capacity share their units, so values in those units
 * need an explicit unit type.
 */
enum UnitType: string
{
    case Pressure = 'pressure';
    case Temperature = 'temperature';
    case SpecificVolume = 'specific_volume';
    case Density = 'density';
    case SpecificEnergy = 'specific_energy';
    case SpecificEntropy = 'specific_entropy';
    case SpecificHeatCapacity = 'specific_heat_capacity';
    case Speed = 'speed';
    case Fraction = 'fraction';

    /**
     * The standard metric unit, the one IAPWS-IF97 calculates in.
     */
    public function standardUnit(): string
    {
        return match ($this) {
            self::Pressure => 'MPa',
            self::Temperature => 'K',
            self::SpecificVolume => 'm³/kg',
            self::Density => 'kg/m³',
            self::SpecificEnergy => 'kJ/kg',
            self::SpecificEntropy, self::SpecificHeatCapacity => 'kJ/(kg·K)',
            self::Speed => 'm/s',
            self::Fraction => 'fraction',
        };
    }

    /**
     * The standard metric unit as an enum case.
     */
    public function standardMeasurementUnit(): MeasurementUnit
    {
        return $this->measurementUnit($this->standardUnit());
    }

    /**
     * The enum of this type's units.
     *
     * @return class-string<MeasurementUnit>
     */
    public function unitEnum(): string
    {
        return match ($this) {
            self::Pressure => PressureUnit::class,
            self::Temperature => TemperatureUnit::class,
            self::SpecificVolume => SpecificVolumeUnit::class,
            self::Density => DensityUnit::class,
            self::SpecificEnergy => SpecificEnergyUnit::class,
            self::SpecificEntropy => SpecificEntropyUnit::class,
            self::SpecificHeatCapacity => SpecificHeatCapacityUnit::class,
            self::Speed => SpeedUnit::class,
            self::Fraction => FractionUnit::class,
        };
    }

    /**
     * The enum case of this type's unit with the given symbol, matched as Units::find() does.
     *
     * @throws UnknownUnitException when no unit has the symbol
     * @throws UnitTypeMismatchException when the symbol is not a unit of this type
     */
    public function measurementUnit(string $symbol): MeasurementUnit
    {
        return $this->unitEnum()::from(Units::find($symbol, $this)->symbol);
    }

    /**
     * @return list<MeasurementUnit>
     */
    public function measurementUnits(): array
    {
        return $this->unitEnum()::cases();
    }

    public function label(): string
    {
        return match ($this) {
            self::Pressure => 'Pressure',
            self::Temperature => 'Temperature',
            self::SpecificVolume => 'Specific volume',
            self::Density => 'Density',
            self::SpecificEnergy => 'Specific energy',
            self::SpecificEntropy => 'Specific entropy',
            self::SpecificHeatCapacity => 'Specific heat capacity',
            self::Speed => 'Speed',
            self::Fraction => 'Fraction',
        };
    }
}
