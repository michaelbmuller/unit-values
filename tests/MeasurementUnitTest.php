<?php

namespace UnitValues\Tests;

use PHPUnit\Framework\TestCase;
use UnitValues\Enums\PressureUnit;
use UnitValues\Enums\SpecificEntropyUnit;
use UnitValues\Enums\SpecificHeatCapacityUnit;
use UnitValues\Enums\TemperatureUnit;
use UnitValues\Exceptions\UnitTypeMismatchException;
use UnitValues\MeasurementUnit;
use UnitValues\Unit;
use UnitValues\Units;
use UnitValues\UnitType;
use UnitValues\UnitValue;

class MeasurementUnitTest extends TestCase
{
    public function test_each_unit_type_enum_has_a_case_for_every_registered_unit_and_no_others(): void
    {
        foreach (UnitType::cases() as $type) {
            $caseSymbols = array_map(fn (MeasurementUnit $unit): string => $unit->symbol(), $type->measurementUnits());
            $registeredSymbols = array_map(fn (Unit $unit): string => $unit->symbol, Units::forType($type));

            $this->assertSame($registeredSymbols, $caseSymbols, $type->name);

            foreach ($type->measurementUnits() as $unit) {
                $this->assertSame($type, $unit->type());
            }
        }
    }

    public function test_unit_values_accept_enum_cases_instead_of_symbols(): void
    {
        $pressure = new UnitValue(150.0, PressureUnit::PsiGauge);

        $this->assertSame('psig', $pressure->unit);
        $this->assertSame(UnitType::Pressure, $pressure->type);
        $this->assertSame(PressureUnit::PsiGauge, $pressure->measurementUnit());
        $this->assertEquals(new UnitValue(150.0, 'psig'), $pressure);
    }

    public function test_enum_cases_identify_units_shared_by_several_types(): void
    {
        $this->assertSame(UnitType::SpecificEntropy, (new UnitValue(6.5, SpecificEntropyUnit::KilojoulePerKilogramKelvin))->type);
        $this->assertSame(UnitType::SpecificHeatCapacity, (new UnitValue(4.2, SpecificHeatCapacityUnit::KilojoulePerKilogramKelvin))->type);
    }

    public function test_it_rejects_an_enum_case_given_with_another_unit_type(): void
    {
        $this->expectException(UnitTypeMismatchException::class);

        new UnitValue(1.0, PressureUnit::Bar, UnitType::Temperature);
    }

    public function test_conversions_accept_enum_cases(): void
    {
        $this->assertEqualsWithDelta(100.0, (new UnitValue(212.0, TemperatureUnit::Fahrenheit))->to(TemperatureUnit::Celsius)->value, 1e-12);
        $this->assertSame('°R', UnitValue::fromStandard(300.0, UnitType::Temperature, TemperatureUnit::Rankine)->unit);
        $this->assertEqualsWithDelta(373.15, TemperatureUnit::Fahrenheit->definition()->toStandard(212.0), 1e-12);
    }

    public function test_symbols_resolve_to_enum_cases(): void
    {
        $this->assertSame(PressureUnit::PsiAbsolute, UnitType::Pressure->measurementUnit('psi'));
        $this->assertSame(TemperatureUnit::Kelvin, UnitType::Temperature->standardMeasurementUnit());
    }
}
