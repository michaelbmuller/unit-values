<?php

namespace UnitValues\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use UnitValues\Exceptions\AmbiguousUnitException;
use UnitValues\Exceptions\InvalidValueException;
use UnitValues\Exceptions\UnitException;
use UnitValues\Exceptions\UnitTypeMismatchException;
use UnitValues\Exceptions\UnknownUnitException;
use UnitValues\Unit;
use UnitValues\Units;
use UnitValues\UnitType;
use UnitValues\UnitValue;

class UnitValueTest extends TestCase
{
    /**
     * Values with exactly known standard metric equivalents.
     *
     * @return array<string, array{float, string, ?UnitType, float}>
     */
    public static function standardEquivalents(): array
    {
        return [
            'kPa' => [101.325, 'kPa', null, 0.101325],
            'bar' => [1.0, 'bar', null, 0.1],
            'atm' => [1.0, 'atm', null, 0.101325],
            'psia' => [1.0, 'psia', null, 0.006894757293168361],
            'psig at zero is one atmosphere' => [0.0, 'psig', null, 0.101325],
            'barg' => [1.0, 'barg', null, 0.201325],
            'torr' => [760.0, 'Torr', null, 0.101325],
            'celsius' => [100.0, '°C', null, 373.15],
            'fahrenheit' => [212.0, '°F', null, 373.15],
            'fahrenheit below zero' => [-40.0, '°F', null, 233.15],
            'rankine' => [491.67, '°R', null, 273.15],
            'cubic foot per pound' => [1.0, 'ft³/lb', null, 0.028316846592 / 0.45359237],
            'liter per kilogram' => [1.0, 'L/kg', null, 0.001],
            'pound per cubic foot' => [1.0, 'lb/ft³', null, 0.45359237 / 0.028316846592],
            'gram per cubic centimeter' => [1.0, 'g/cm³', null, 1000.0],
            'Btu per pound' => [1.0, 'Btu/lb', null, 2.326],
            'joule per kilogram' => [1000.0, 'J/kg', null, 1.0],
            'Btu per pound degree Fahrenheit entropy' => [1.0, 'Btu/(lb·°F)', UnitType::SpecificEntropy, 4.1868],
            'joule per kilogram kelvin heat capacity' => [4186.8, 'J/(kg·K)', UnitType::SpecificHeatCapacity, 4.1868],
            'foot per second' => [1.0, 'ft/s', null, 0.3048],
            'kilometer per hour' => [3.6, 'km/h', null, 1.0],
            'percent' => [85.0, '%', null, 0.85],
        ];
    }

    #[DataProvider('standardEquivalents')]
    public function test_it_converts_to_the_standard_metric_unit(float $value, string $unit, ?UnitType $type, float $standard): void
    {
        $this->assertEqualsWithDelta($standard, (new UnitValue($value, $unit, $type))->toStandard(), abs($standard) * 1e-12 + 1e-12);
    }

    public function test_every_unit_round_trips_through_its_standard_unit(): void
    {
        foreach (Units::all() as $unit) {
            $value = UnitValue::fromStandard((new UnitValue(123.456, $unit->symbol, $unit->type))->toStandard(), $unit->type, $unit->symbol);

            $this->assertEqualsWithDelta(123.456, $value->value, 1e-9, "{$unit->type->name} {$unit->symbol}");
        }
    }

    public function test_every_type_has_its_standard_unit_with_a_factor_of_one(): void
    {
        foreach (UnitType::cases() as $type) {
            $standard = array_values(array_filter(Units::forType($type), fn (Unit $unit): bool => $unit->isStandard()));

            $this->assertCount(1, $standard, $type->name);
            $this->assertSame(1.0, $standard[0]->factor);
            $this->assertSame(0.0, $standard[0]->offset);
        }
    }

    /**
     * @return array<string, array{string, ?UnitType, string}>
     */
    public static function writtenForms(): array
    {
        return [
            'ascii cube' => ['m3/kg', null, 'm³/kg'],
            'caret cube' => ['ft^3/lb', null, 'ft³/lb'],
            'space separator' => ['kJ/kg K', UnitType::SpecificEntropy, 'kJ/(kg·K)'],
            'asterisk separator' => ['kJ/(kg*K)', UnitType::SpecificHeatCapacity, 'kJ/(kg·K)'],
            'hyphen separator' => ['Btu/lb-F', UnitType::SpecificEntropy, 'Btu/(lb·°F)'],
            'deg prefix' => ['degF', null, '°F'],
            'bare letter' => ['C', null, '°C'],
            'lowercase' => ['kpa', null, 'kPa'],
            'uppercase' => ['PSIA', null, 'psia'],
            'psi alias' => ['psi', null, 'psia'],
            'empty fraction' => ['', null, 'fraction'],
            'all-lowercase mega prefix' => ['mpa', null, 'MPa'],
            'all-uppercase milli prefix' => ['MBAR', null, 'mbar'],
            'mixed case with the prefix in its own case' => ['Mpa', null, 'MPa'],
            'uppercase alias' => ['PSI', null, 'psia'],
        ];
    }

    #[DataProvider('writtenForms')]
    public function test_it_recognizes_common_ways_of_writing_units(string $unit, ?UnitType $type, string $symbol): void
    {
        $this->assertSame($symbol, (new UnitValue(1.0, $unit, $type))->unit);
    }

    public function test_it_infers_the_unit_type_from_a_descriptive_unit(): void
    {
        $this->assertSame(UnitType::Pressure, (new UnitValue(150.0, 'psig'))->type);
        $this->assertSame(UnitType::Temperature, (new UnitValue(500.0, '°F'))->type);
    }

    public function test_it_requires_the_unit_type_for_a_unit_shared_by_several_types(): void
    {
        $this->expectException(AmbiguousUnitException::class);

        new UnitValue(6.5, 'kJ/(kg·K)');
    }

    public function test_it_rejects_a_unit_of_another_type(): void
    {
        $this->expectException(UnitTypeMismatchException::class);

        new UnitValue(100.0, 'psia', UnitType::Temperature);
    }

    public function test_it_rejects_unknown_units(): void
    {
        $this->expectException(UnknownUnitException::class);

        new UnitValue(1.0, 'furlong');
    }

    public function test_it_converts_between_units_of_the_same_type(): void
    {
        $temperature = (new UnitValue(212.0, '°F'))->to('°C');

        $this->assertSame('°C', $temperature->unit);
        $this->assertEqualsWithDelta(100.0, $temperature->value, 1e-12);
    }

    public function test_it_asserts_the_unit_type(): void
    {
        $pressure = new UnitValue(1.0, 'bar');

        $this->assertSame($pressure, $pressure->assertType(UnitType::Pressure));

        $this->expectException(UnitTypeMismatchException::class);
        $pressure->assertType(UnitType::Temperature);
    }

    public function test_it_serializes_to_and_from_arrays(): void
    {
        $entropy = new UnitValue(1.6, 'Btu/(lb·°F)', UnitType::SpecificEntropy);

        $this->assertSame(['value' => 1.6, 'unit' => 'Btu/(lb·°F)', 'type' => 'specific_entropy'], json_decode((string) json_encode($entropy), true));
        $this->assertEquals($entropy, UnitValue::fromArray($entropy->toArray()));
        $this->assertEquals(new UnitValue(25.0, '°C'), UnitValue::fromArray(['value' => '25', 'unit' => 'degC']));
    }

    public function test_it_formats_values_with_their_units(): void
    {
        $this->assertSame('3.5 MPa', (string) new UnitValue(3.5, 'MPa'));
        $this->assertSame('85.00%', (new UnitValue(85.0, '%'))->format(2));
        $this->assertSame('0.85', (string) new UnitValue(0.85, 'fraction'));
    }

    /**
     * Mixed-case symbols that write m in the opposite case to a unit name another unit:
     * millipascal, megabar, and millijoule per kilogram are not MPa, mbar, and MJ/kg.
     *
     * @return array<string, array{string}>
     */
    public static function flippedPrefixes(): array
    {
        return [
            'millipascal' => ['mPa'],
            'megabar' => ['Mbar'],
            'millijoule per kilogram' => ['mJ/kg'],
        ];
    }

    #[DataProvider('flippedPrefixes')]
    public function test_it_does_not_confuse_the_milli_and_mega_prefixes(string $unit): void
    {
        $this->expectException(UnknownUnitException::class);

        new UnitValue(1.0, $unit);
    }

    /**
     * @return array<string, array{float}>
     */
    public static function nonFiniteValues(): array
    {
        return [
            'NaN' => [NAN],
            'infinity' => [INF],
            'negative infinity' => [-INF],
        ];
    }

    #[DataProvider('nonFiniteValues')]
    public function test_it_rejects_values_that_are_not_finite(float $value): void
    {
        $this->expectException(InvalidValueException::class);

        new UnitValue($value, 'K');
    }

    /**
     * @return array<string, array{array<mixed>}>
     */
    public static function invalidArrays(): array
    {
        return [
            'missing value' => [['unit' => 'K']],
            'null value' => [['value' => null, 'unit' => 'K']],
            'empty value' => [['value' => '', 'unit' => 'K']],
            'text value' => [['value' => 'abc', 'unit' => 'K']],
            'boolean value' => [['value' => true, 'unit' => 'K']],
            'infinite value' => [['value' => '1e999', 'unit' => 'K']],
            'missing unit' => [['value' => 1.0]],
            'non-string unit' => [['value' => 1.0, 'unit' => 5]],
            'unknown type' => [['value' => 1.0, 'unit' => 'K', 'type' => 'length']],
            'non-string type' => [['value' => 1.0, 'unit' => 'K', 'type' => 1]],
        ];
    }

    /**
     * @param  array<mixed>  $data
     */
    #[DataProvider('invalidArrays')]
    public function test_it_rejects_arrays_that_do_not_describe_a_unit_value(array $data): void
    {
        $this->expectException(InvalidValueException::class);

        UnitValue::fromArray($data);
    }

    public function test_every_exception_is_a_unit_exception(): void
    {
        foreach ([fn () => new UnitValue(1.0, 'furlong'), fn () => new UnitValue(NAN, 'K'), fn () => UnitValue::fromArray([])] as $call) {
            try {
                $call();
                $this->fail('Expected an exception.');
            } catch (UnitException $exception) {
                $this->assertInstanceOf(\InvalidArgumentException::class, $exception);
            }
        }
    }
}
