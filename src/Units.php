<?php

namespace UnitValues;

use UnitValues\Exceptions\AmbiguousUnitException;
use UnitValues\Exceptions\UnitTypeMismatchException;
use UnitValues\Exceptions\UnknownUnitException;

/**
 * The registry of supported units. Conversion factors are exact by definition or taken from
 * NIST Special Publication 811 (2008), Appendix B.
 *
 * Unit symbols are matched ignoring whitespace, parentheses, and the separators · ⋅ • * . - so that
 * "kJ/(kg·K)", "kJ/kg K", and "kJ/kg-K" are the same unit; "3" or "^3" after a letter means "³",
 * "2" or "^2" means "²", and "º" means "°". An empty or blank symbol, or "-", means a fraction;
 * other symbols made only of separators, and symbols that are not valid UTF-8, are unknown.
 * Matching is case-sensitive, as SI unit symbols are: "mPa" is not "MPa" and "kn" is not "kN".
 * An unknown symbol that differs from a unit only in case is suggested in the exception message,
 * but never matched.
 */
final class Units
{
    /** Pounds-force per square inch in megapascals. */
    private const float PSI = 0.006894757293168361;

    /** Standard atmosphere in megapascals, the reference for gauge pressures. */
    private const float STANDARD_ATMOSPHERE = 0.101325;

    /** British thermal unit (International Table) per pound in kJ/kg. */
    private const float BTU_PER_POUND = 2.326;

    /** International Table calorie in joules. */
    private const float CALORIE = 4.1868;

    /** Cubic foot in cubic meters. */
    private const float CUBIC_FOOT = 0.028316846592;

    /** Pound in kilograms. */
    private const float POUND = 0.45359237;

    /** Conventional millimeter of mercury in megapascals. */
    private const float MILLIMETER_OF_MERCURY = 1.33322387415e-4;

    /** US gallon in cubic meters. */
    private const float US_GALLON = 0.003785411784;

    /**
     * Units by type: [symbol, name, factor, offset, aliases], where standard = (value + offset) × factor.
     *
     * @var array<string, list<array{string, string, float, float, list<string>}>>
     */
    private const array DEFINITIONS = [
        'pressure' => [
            ['MPa', 'megapascal', 1.0, 0.0, []],
            ['Pa', 'pascal', 1e-6, 0.0, []],
            ['hPa', 'hectopascal', 1e-4, 0.0, []],
            ['kPa', 'kilopascal', 1e-3, 0.0, []],
            ['GPa', 'gigapascal', 1e3, 0.0, []],
            ['bar', 'bar', 0.1, 0.0, ['bara']],
            ['mbar', 'millibar', 1e-4, 0.0, []],
            ['barg', 'bar gauge', 0.1, self::STANDARD_ATMOSPHERE / 0.1, []],
            ['atm', 'standard atmosphere', self::STANDARD_ATMOSPHERE, 0.0, []],
            ['psia', 'pound-force per square inch absolute', self::PSI, 0.0, ['psi', 'lbf/in²']],
            ['psig', 'pound-force per square inch gauge', self::PSI, self::STANDARD_ATMOSPHERE / self::PSI, []],
            ['kgf/cm²', 'kilogram-force per square centimeter', 0.0980665, 0.0, ['at']],
            ['Torr', 'torr', self::STANDARD_ATMOSPHERE / 760.0, 0.0, []],
            ['mmHg', 'millimeter of mercury', self::MILLIMETER_OF_MERCURY, 0.0, []],
            ['inHg', 'inch of mercury', self::MILLIMETER_OF_MERCURY * 25.4, 0.0, []],
        ],
        'temperature' => [
            ['K', 'kelvin', 1.0, 0.0, []],
            ['°C', 'degree Celsius', 1.0, 273.15, ['C', 'degC', '℃']],
            ['°F', 'degree Fahrenheit', 5.0 / 9.0, 459.67, ['F', 'degF', '℉']],
            ['°R', 'degree Rankine', 5.0 / 9.0, 0.0, ['R', 'degR']],
        ],
        'specific_volume' => [
            ['m³/kg', 'cubic meter per kilogram', 1.0, 0.0, []],
            ['L/kg', 'liter per kilogram', 1e-3, 0.0, ['l/kg', 'dm³/kg']],
            ['cm³/g', 'cubic centimeter per gram', 1e-3, 0.0, ['mL/g', 'ml/g']],
            ['ft³/lb', 'cubic foot per pound', self::CUBIC_FOOT / self::POUND, 0.0, []],
        ],
        'density' => [
            ['kg/m³', 'kilogram per cubic meter', 1.0, 0.0, []],
            ['g/cm³', 'gram per cubic centimeter', 1e3, 0.0, ['g/mL', 'g/ml']],
            ['g/L', 'gram per liter', 1.0, 0.0, ['g/l']],
            ['kg/L', 'kilogram per liter', 1e3, 0.0, ['kg/l', 'kg/dm³']],
            ['lb/ft³', 'pound per cubic foot', self::POUND / self::CUBIC_FOOT, 0.0, []],
            ['lb/gal', 'pound per US gallon', self::POUND / self::US_GALLON, 0.0, []],
        ],
        'specific_energy' => [
            ['kJ/kg', 'kilojoule per kilogram', 1.0, 0.0, []],
            ['J/kg', 'joule per kilogram', 1e-3, 0.0, []],
            ['MJ/kg', 'megajoule per kilogram', 1e3, 0.0, []],
            ['Btu/lb', 'British thermal unit per pound', self::BTU_PER_POUND, 0.0, []],
            ['kcal/kg', 'kilocalorie per kilogram', self::CALORIE, 0.0, []],
            ['cal/g', 'calorie per gram', self::CALORIE, 0.0, []],
            ['kWh/kg', 'kilowatt hour per kilogram', 3600.0, 0.0, []],
        ],
        'specific_entropy' => [
            ['kJ/(kg·K)', 'kilojoule per kilogram kelvin', 1.0, 0.0, ['kJ/(kg·°C)']],
            ['J/(kg·K)', 'joule per kilogram kelvin', 1e-3, 0.0, ['J/(kg·°C)']],
            ['Btu/(lb·°F)', 'British thermal unit per pound degree Fahrenheit', self::CALORIE, 0.0, ['Btu/(lb·°R)', 'Btu/(lb·F)', 'Btu/(lb·R)']],
            ['kcal/(kg·K)', 'kilocalorie per kilogram kelvin', self::CALORIE, 0.0, ['kcal/(kg·°C)']],
            ['cal/(g·K)', 'calorie per gram kelvin', self::CALORIE, 0.0, ['cal/(g·°C)']],
        ],
        'specific_heat_capacity' => [
            ['kJ/(kg·K)', 'kilojoule per kilogram kelvin', 1.0, 0.0, ['kJ/(kg·°C)']],
            ['J/(kg·K)', 'joule per kilogram kelvin', 1e-3, 0.0, ['J/(kg·°C)']],
            ['Btu/(lb·°F)', 'British thermal unit per pound degree Fahrenheit', self::CALORIE, 0.0, ['Btu/(lb·°R)', 'Btu/(lb·F)', 'Btu/(lb·R)']],
            ['kcal/(kg·K)', 'kilocalorie per kilogram kelvin', self::CALORIE, 0.0, ['kcal/(kg·°C)']],
            ['cal/(g·K)', 'calorie per gram kelvin', self::CALORIE, 0.0, ['cal/(g·°C)']],
        ],
        'speed' => [
            ['m/s', 'meter per second', 1.0, 0.0, []],
            ['km/h', 'kilometer per hour', 1.0 / 3.6, 0.0, ['kph']],
            ['ft/s', 'foot per second', 0.3048, 0.0, ['fps']],
            ['mph', 'mile per hour', 0.44704, 0.0, []],
            ['kn', 'knot', 1852.0 / 3600.0, 0.0, ['kt']],
        ],
        'fraction' => [
            ['fraction', 'fraction', 1.0, 0.0, []],
            ['%', 'percent', 0.01, 0.0, ['percent']],
        ],
    ];

    /** @var array<string, list<Unit>>|null units by normalized symbol */
    private static ?array $bySymbol = null;

    /** @var array<string, list<string>>|null symbols and aliases by lowercase normalized form, for suggestions */
    private static ?array $byLowercaseSymbol = null;

    /**
     * Find a unit by symbol or enum case, within a unit type when given.
     *
     * @throws UnknownUnitException when no unit has the symbol
     * @throws UnitTypeMismatchException when the symbol is not a unit of the given type
     * @throws AmbiguousUnitException when the symbol belongs to several types and none is given
     */
    public static function find(string|MeasurementUnit $symbol, ?UnitType $type = null): Unit
    {
        if ($symbol instanceof MeasurementUnit) {
            $type ??= $symbol->type();
            $symbol = $symbol->symbol();
        }

        $candidates = self::candidates($symbol);

        if ($candidates === []) {
            $variants = self::caseVariants($symbol);
            $hint = $variants === [] ? '' : ' Unit symbols are case-sensitive; '.implode(' and ', array_map(self::quote(...), $variants)).(count($variants) > 1 ? ' differ' : ' differs').' only in case.';

            throw new UnknownUnitException('Unknown unit '.self::quote($symbol).'.'.$hint);
        }

        if ($type !== null) {
            foreach ($candidates as $unit) {
                if ($unit->type === $type) {
                    return $unit;
                }
            }

            $types = implode(', ', array_map(fn (Unit $unit): string => strtolower($unit->type->label()), $candidates));

            throw new UnitTypeMismatchException(self::quote($symbol)." is a unit of {$types}, not ".strtolower($type->label()).'.');
        }

        if (count($candidates) > 1) {
            $types = implode(', ', array_map(fn (Unit $unit): string => strtolower($unit->type->label()), $candidates));

            throw new AmbiguousUnitException(self::quote($symbol)." is a unit of several types ({$types}); give the unit type.");
        }

        return $candidates[0];
    }

    /**
     * @return list<Unit>
     */
    public static function forType(UnitType $type): array
    {
        return array_map(
            fn (array $definition): Unit => self::unit($type, $definition),
            self::DEFINITIONS[$type->value],
        );
    }

    /**
     * Every supported unit.
     *
     * @return list<Unit>
     */
    public static function all(): array
    {
        return array_merge(...array_map(self::forType(...), UnitType::cases()));
    }

    /**
     * @return list<Unit>
     */
    private static function candidates(string $symbol): array
    {
        if (preg_match('//u', $symbol) !== 1) {
            return [];
        }

        if (in_array(preg_replace('/\s/u', '', $symbol), ['', '-'], true)) {
            return [self::find(UnitType::Fraction->standardUnit(), UnitType::Fraction)];
        }

        self::buildIndex();
        $key = self::normalize($symbol);

        if ($key === '') {
            return [];
        }

        if (isset(self::$bySymbol[$key])) {
            return self::$bySymbol[$key];
        }

        return [];
    }

    /**
     * The symbols and aliases written like the given symbol apart from case.
     *
     * @return list<string>
     */
    private static function caseVariants(string $symbol): array
    {
        if (preg_match('//u', $symbol) !== 1) {
            return [];
        }

        self::buildIndex();

        return array_values(array_unique(self::$byLowercaseSymbol[strtolower(self::normalize($symbol))] ?? []));
    }

    private static function buildIndex(): void
    {
        if (self::$bySymbol !== null) {
            return;
        }

        self::$bySymbol = [];
        self::$byLowercaseSymbol = [];

        foreach (self::all() as $unit) {
            $keys = [];

            foreach ([$unit->symbol, ...$unit->aliases] as $form) {
                $keys[self::normalize($form)] = $form;
            }

            foreach ($keys as $key => $form) {
                self::$bySymbol[$key][] = $unit;
                self::$byLowercaseSymbol[strtolower($key)][] = $form;
            }
        }
    }

    /**
     * The symbol in quotes for a message, with invalid UTF-8 replaced and long input shortened.
     */
    private static function quote(string $symbol): string
    {
        if (strlen($symbol) > 40) {
            $symbol = substr($symbol, 0, 40).'…';
        }

        return (string) json_encode($symbol, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private static function normalize(string $symbol): string
    {
        $symbol = str_replace(['^3', '^2', 'º'], ['³', '²', '°'], $symbol);
        $symbol = (string) preg_replace('/(?<=[A-Za-z])3/', '³', $symbol);
        $symbol = (string) preg_replace('/(?<=[A-Za-z])2(?![A-Za-z])/', '²', $symbol);

        return (string) preg_replace('/[\s()·*.\-⋅•]/u', '', $symbol);
    }

    /**
     * @param  array{string, string, float, float, list<string>}  $definition
     */
    private static function unit(UnitType $type, array $definition): Unit
    {
        [$symbol, $name, $factor, $offset, $aliases] = $definition;

        return new Unit($type, $symbol, $name, $factor, $offset, $aliases);
    }
}
