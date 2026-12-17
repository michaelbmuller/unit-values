<?php

namespace UnitValues\Tests;

use PHPUnit\Framework\TestCase;
use UnitValues\Enums\FractionUnit;
use UnitValues\Enums\PressureUnit;
use UnitValues\Enums\SpecificEnergyUnit;
use UnitValues\Enums\TemperatureUnit;
use UnitValues\Exceptions\UnitTypeMismatchException;
use UnitValues\UnitSystem;
use UnitValues\UnitType;

class UnitSystemTest extends TestCase
{
    public function test_the_standard_system_uses_each_types_standard_unit(): void
    {
        $system = UnitSystem::standard();

        foreach (UnitType::cases() as $type) {
            $this->assertSame($type->standardUnit(), $system->unitFor($type));
        }
    }

    public function test_it_expresses_standard_values_in_its_units(): void
    {
        $temperature = UnitSystem::usCustomary()->fromStandard(373.15, UnitType::Temperature);

        $this->assertSame('°F', $temperature->unit);
        $this->assertEqualsWithDelta(212.0, $temperature->value, 1e-9);
    }

    public function test_with_returns_a_copy_using_the_canonical_symbol(): void
    {
        $standard = UnitSystem::standard();
        $custom = $standard->with(UnitType::Pressure, 'psi');

        $this->assertSame('psia', $custom->unitFor(UnitType::Pressure));
        $this->assertSame('MPa', $standard->unitFor(UnitType::Pressure));
    }

    public function test_with_rejects_a_unit_of_another_type(): void
    {
        $this->expectException(UnitTypeMismatchException::class);

        UnitSystem::standard()->with(UnitType::Pressure, '°C');
    }

    public function test_a_custom_system_uses_the_given_units_and_standard_units_otherwise(): void
    {
        $system = UnitSystem::custom(
            pressure: PressureUnit::Kilopascal,
            temperature: '°C',
            fraction: FractionUnit::Percent,
        );

        $this->assertSame('kPa', $system->unitFor(UnitType::Pressure));
        $this->assertSame(TemperatureUnit::Celsius, $system->measurementUnitFor(UnitType::Temperature));
        $this->assertSame('%', $system->unitFor(UnitType::Fraction));
        $this->assertSame('kJ/kg', $system->unitFor(UnitType::SpecificEnergy));
        $this->assertEquals(UnitSystem::standard(), UnitSystem::custom());
    }

    public function test_a_custom_system_rejects_a_unit_of_another_type(): void
    {
        $this->expectException(UnitTypeMismatchException::class);

        UnitSystem::custom(pressure: '°F');
    }

    public function test_with_units_sets_each_unit_for_its_own_type(): void
    {
        $system = UnitSystem::metric()->withUnits(PressureUnit::PsiGauge, SpecificEnergyUnit::BtuPerPound);

        $this->assertSame('psig', $system->unitFor(UnitType::Pressure));
        $this->assertSame('Btu/lb', $system->unitFor(UnitType::SpecificEnergy));
        $this->assertSame('°C', $system->unitFor(UnitType::Temperature));
    }
}
