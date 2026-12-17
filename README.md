# Unit Values

[![Tests](https://github.com/michaelbmuller/unit-values/actions/workflows/ci.yml/badge.svg)](https://github.com/michaelbmuller/unit-values/actions/workflows/ci.yml)
[![Latest version](https://img.shields.io/packagist/v/michaelbmuller/unit-values)](https://packagist.org/packages/michaelbmuller/unit-values)
[![PHP version](https://img.shields.io/packagist/dependency-v/michaelbmuller/unit-values/php)](https://packagist.org/packages/michaelbmuller/unit-values)
[![License](https://img.shields.io/packagist/l/michaelbmuller/unit-values)](LICENSE)

Values with measurement units for PHP, converted to and from the standard metric units used by
[IAPWS-IF97](https://github.com/michaelbmuller/iapws-if97). No dependencies.

```bash
composer require michaelbmuller/unit-values
```

## Usage

```php
use UnitValues\Enums\PressureUnit;
use UnitValues\Enums\SpecificEntropyUnit;
use UnitValues\Enums\TemperatureUnit;
use UnitValues\UnitSystem;
use UnitValues\UnitType;
use UnitValues\UnitValue;

$pressure = new UnitValue(150.0, 'psig');          // the unit type is inferred: Pressure
$pressure->toStandard();                            // ≈ 1.135539 (MPa)
$pressure->to('bar');                               // ≈ 11.355 bar

// Specific entropy and specific heat capacity share units, so give the type...
$entropy = new UnitValue(1.6, 'Btu/(lb·°F)', UnitType::SpecificEntropy);

// ...or use an enum case, which carries its type.
$entropy = new UnitValue(1.6, SpecificEntropyUnit::BtuPerPoundFahrenheit);
$pressure = new UnitValue(150.0, PressureUnit::PsiGauge);
$pressure->to(PressureUnit::Bar);
$pressure->measurementUnit();                       // PressureUnit::PsiGauge

UnitValue::fromStandard(373.15, UnitType::Temperature, '°F');   // ≈ 212 °F
UnitSystem::usCustomary()->fromStandard(373.15, UnitType::Temperature);

json_encode($entropy, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
// {"value":1.6,"unit":"Btu/(lb·°F)","type":"specific_entropy"}
UnitValue::fromArray(['value' => '25', 'unit' => 'degC']);
```

A `UnitValue` holds the entered value, the unit's canonical symbol, and its `UnitType`. Unit
symbols are matched ignoring whitespace, parentheses, and the separators `· ⋅ • * . -`, so
`kJ/kg K` and `kJ/(kg*K)` both mean `kJ/(kg·K)`, and `m3/kg` means `m³/kg`. Matching is
case-sensitive, as SI unit symbols are: `mPa` (millipascal) is not `MPa`, and `kpa` or `PSIA` are
unknown units. The exception message names a symbol or alias that differs only in case, without
using it. An empty or blank unit, or `-`, means a fraction.

Values must be finite numbers, and a conversion that overflows throws. `UnitValue::fromArray()`
accepts untrusted input, such as decoded JSON or a form, and checks that it has a numeric `value`,
a `unit` symbol, and, if given, a valid `type`.

Every exception extends `UnitValues\Exceptions\UnitException`, itself an
`\InvalidArgumentException`:

- `UnknownUnitException` for a symbol that matches no unit.
- `AmbiguousUnitException` for a symbol shared by several unit types when no type is given.
- `UnitTypeMismatchException` for a unit or value of the wrong type.
- `InvalidValueException` for a value that is NaN or infinite, or an array that does not
  describe a unit value.

## Units

| Unit type | Standard | Other units |
| --- | --- | --- |
| Pressure | MPa | Pa, hPa, kPa, GPa, bar, mbar, barg, atm, psia (psi), psig, kgf/cm², Torr, mmHg, inHg |
| Temperature | K | °C, °F, °R |
| Specific volume | m³/kg | L/kg, cm³/g, ft³/lb |
| Density | kg/m³ | g/cm³, g/L, kg/L, lb/ft³, lb/gal |
| Specific energy | kJ/kg | J/kg, MJ/kg, Btu/lb, kcal/kg, cal/g, kWh/kg |
| Specific entropy | kJ/(kg·K) | J/(kg·K), Btu/(lb·°F), kcal/(kg·K), cal/(g·K) |
| Specific heat capacity | kJ/(kg·K) | J/(kg·K), Btu/(lb·°F), kcal/(kg·K), cal/(g·K) |
| Speed | m/s | km/h, ft/s, mph, kn |
| Fraction | fraction | % |

Besides the symbols in the table, these aliases are accepted:

- Pressure: `bara` (bar), `psi` and `lbf/in²` (psia), `at` (kgf/cm²).
- Temperature: `C`, `degC`, and `℃` (°C); `F`, `degF`, and `℉` (°F); `R` and `degR` (°R).
- Specific volume: `l/kg` and `dm³/kg` (L/kg), `mL/g` and `ml/g` (cm³/g).
- Density: `g/mL` and `g/ml` (g/cm³), `g/l` (g/L), `kg/l` and `kg/dm³` (kg/L).
- Specific entropy and specific heat capacity: `kJ/(kg·°C)`, `J/(kg·°C)`, `kcal/(kg·°C)`, and
  `cal/(g·°C)` for their kelvin forms; `Btu/(lb·°R)`, `Btu/(lb·F)`, and `Btu/(lb·R)` (Btu/(lb·°F)).
- Speed: `kph` (km/h), `fps` (ft/s), `kt` (kn).
- Fraction: `percent` (%).

Gauge pressures (psig, barg) are relative to one standard atmosphere, 101.325 kPa. Btu and
calories are International Table units.

Each unit type has an enum of its units in `UnitValues\Enums`, backed by the canonical symbol:
`PressureUnit`, `TemperatureUnit`, `SpecificVolumeUnit`, `DensityUnit`, `SpecificEnergyUnit`,
`SpecificEntropyUnit`, `SpecificHeatCapacityUnit`, `SpeedUnit`, and `FractionUnit`. They
implement `UnitValues\MeasurementUnit` and are accepted anywhere a unit symbol is.

## Unit systems

`UnitSystem` picks a unit for each type: `UnitSystem::standard()`, `metric()` (bar, °C), and
`usCustomary()` (psia, °F, ft³/lb, lb/ft³, Btu/lb, Btu/(lb·°F), ft/s). Build your own with
`custom()`, where any type left out uses its standard unit, or change units with `with()` and
`withUnits()`:

```php
$units = UnitSystem::custom(
    pressure: PressureUnit::Kilopascal,
    temperature: TemperatureUnit::Celsius,
    specificEnergy: 'Btu/lb',
);

$units = UnitSystem::metric()->withUnits(PressureUnit::PsiGauge, TemperatureUnit::Fahrenheit);
$units->fromStandard(373.15, UnitType::Temperature);   // ≈ 212 °F
```

## Public API

`UnitValue`, `UnitType`, `UnitSystem`, `Unit`, `Units`, `MeasurementUnit`, the enums in
`UnitValues\Enums`, and the exceptions are the public API and follow semantic versioning. Until
1.0.0, a minor release such as 0.2.0 can change the public API; patch releases won't. Anything
marked `@internal` can change in any release.

## Testing

```bash
composer test       # PHPUnit
composer analyse    # PHPStan, level max
composer format     # Pint
```

## Contributing

Bug reports and pull requests are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md), and report
incorrect conversions or security problems as described in [SECURITY.md](SECURITY.md).

## License

MIT. See [LICENSE](LICENSE).
