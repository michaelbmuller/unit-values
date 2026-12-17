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
use UnitValues\Exceptions\InvalidValueException;
use UnitValues\Exceptions\UnitTypeMismatchException;
use UnitValues\Exceptions\UnknownUnitException;

/**
 * The unit chosen for each unit type, used to present results in a user's units.
 */
final readonly class UnitSystem
{
    /**
     * @param  array<string, string>  $units  unit symbols by unit type value
     */
    private function __construct(private array $units) {}

    /**
     * The standard metric units: MPa, K, m³/kg, kg/m³, kJ/kg, kJ/(kg·K), m/s, and fraction.
     */
    public static function standard(): self
    {
        return self::custom();
    }

    /**
     * Common metric engineering units: bar, °C, and otherwise the standard units.
     */
    public static function metric(): self
    {
        return self::custom(
            pressure: PressureUnit::Bar,
            temperature: TemperatureUnit::Celsius,
        );
    }

    /**
     * US customary units: psia, °F, ft³/lb, lb/ft³, Btu/lb, Btu/(lb·°F), ft/s.
     */
    public static function usCustomary(): self
    {
        return self::custom(
            pressure: PressureUnit::PsiAbsolute,
            temperature: TemperatureUnit::Fahrenheit,
            specificVolume: SpecificVolumeUnit::CubicFootPerPound,
            density: DensityUnit::PoundPerCubicFoot,
            specificEnergy: SpecificEnergyUnit::BtuPerPound,
            specificEntropy: SpecificEntropyUnit::BtuPerPoundFahrenheit,
            specificHeatCapacity: SpecificHeatCapacityUnit::BtuPerPoundFahrenheit,
            speed: SpeedUnit::FootPerSecond,
        );
    }

    /**
     * A unit system with a chosen unit for each type, by enum case or symbol; types left out
     * use their standard metric unit.
     *
     * @throws UnknownUnitException when no unit has a given symbol
     * @throws UnitTypeMismatchException when a given symbol is not a unit of its type
     */
    public static function custom(
        PressureUnit|string $pressure = PressureUnit::Megapascal,
        TemperatureUnit|string $temperature = TemperatureUnit::Kelvin,
        SpecificVolumeUnit|string $specificVolume = SpecificVolumeUnit::CubicMeterPerKilogram,
        DensityUnit|string $density = DensityUnit::KilogramPerCubicMeter,
        SpecificEnergyUnit|string $specificEnergy = SpecificEnergyUnit::KilojoulePerKilogram,
        SpecificEntropyUnit|string $specificEntropy = SpecificEntropyUnit::KilojoulePerKilogramKelvin,
        SpecificHeatCapacityUnit|string $specificHeatCapacity = SpecificHeatCapacityUnit::KilojoulePerKilogramKelvin,
        SpeedUnit|string $speed = SpeedUnit::MeterPerSecond,
        FractionUnit|string $fraction = FractionUnit::Fraction,
    ): self {
        $units = [
            UnitType::Pressure->value => $pressure,
            UnitType::Temperature->value => $temperature,
            UnitType::SpecificVolume->value => $specificVolume,
            UnitType::Density->value => $density,
            UnitType::SpecificEnergy->value => $specificEnergy,
            UnitType::SpecificEntropy->value => $specificEntropy,
            UnitType::SpecificHeatCapacity->value => $specificHeatCapacity,
            UnitType::Speed->value => $speed,
            UnitType::Fraction->value => $fraction,
        ];

        foreach ($units as $type => $unit) {
            $units[$type] = Units::find($unit, UnitType::from($type))->symbol;
        }

        return new self($units);
    }

    /**
     * A copy using the given unit for a unit type.
     *
     * @throws UnknownUnitException when no unit has the symbol
     * @throws UnitTypeMismatchException when the unit is not of the given type
     */
    public function with(UnitType $type, MeasurementUnit|string $unit): self
    {
        $units = $this->units;
        $units[$type->value] = Units::find($unit, $type)->symbol;

        return new self($units);
    }

    /**
     * A copy using each given unit for its own unit type.
     */
    public function withUnits(MeasurementUnit ...$units): self
    {
        $system = $this;

        foreach ($units as $unit) {
            $system = $system->with($unit->type(), $unit);
        }

        return $system;
    }

    public function unitFor(UnitType $type): string
    {
        return $this->units[$type->value];
    }

    public function measurementUnitFor(UnitType $type): MeasurementUnit
    {
        return $type->unitEnum()::from($this->unitFor($type));
    }

    /**
     * Express a value in the standard unit of a type as a value in this system's unit.
     *
     * @throws InvalidValueException when the value is not finite or overflows in the unit
     */
    public function fromStandard(float $standardValue, UnitType $type): UnitValue
    {
        return UnitValue::fromStandard($standardValue, $type, $this->unitFor($type));
    }
}
