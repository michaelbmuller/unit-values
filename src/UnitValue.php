<?php

namespace UnitValues;

use UnitValues\Exceptions\AmbiguousUnitException;
use UnitValues\Exceptions\InvalidValueException;
use UnitValues\Exceptions\UnitTypeMismatchException;
use UnitValues\Exceptions\UnknownUnitException;

/**
 * A value with its measurement unit and unit type.
 *
 * The unit can be a symbol such as "psia" or an enum case such as PressureUnit::PsiAbsolute.
 *
 * The unit type is optional when the unit symbol identifies it, as "psia" or "°F" do, and
 * required when the symbol is shared, as "kJ/(kg·K)" is by specific entropy and specific heat
 * capacity. The unit is stored as its canonical symbol. The value must be a finite number.
 */
final readonly class UnitValue implements \JsonSerializable, \Stringable
{
    public float $value;

    public string $unit;

    public UnitType $type;

    /**
     * @throws InvalidValueException when the value is NaN or infinite
     * @throws UnknownUnitException when no unit has the symbol
     * @throws UnitTypeMismatchException when the unit is not of the given type
     * @throws AmbiguousUnitException when the symbol belongs to several types and none is given
     */
    public function __construct(float $value, string|MeasurementUnit $unit, ?UnitType $type = null)
    {
        if (! is_finite($value)) {
            throw new InvalidValueException('Expected a finite value, got '.var_export($value, true).'.');
        }

        $this->value = $value + 0.0;

        $definition = Units::find($unit, $type);
        $this->unit = $definition->symbol;
        $this->type = $definition->type;
    }

    /**
     * Create a value from a value in the standard unit of the type, expressed in the given
     * unit or else the standard unit.
     *
     * @throws InvalidValueException when the value is not finite or overflows in the unit
     * @throws UnknownUnitException when no unit has the symbol
     * @throws UnitTypeMismatchException when the unit is not of the given type
     */
    public static function fromStandard(float $standardValue, UnitType $type, string|MeasurementUnit|null $unit = null): self
    {
        $definition = Units::find($unit ?? $type->standardUnit(), $type);
        $value = $definition->fromStandard($standardValue);

        if (is_finite($standardValue) && ! is_finite($value)) {
            throw new InvalidValueException("{$standardValue} {$type->standardUnit()} is too large to express in {$definition->symbol}.");
        }

        return new self($value, $definition->symbol, $type);
    }

    /**
     * Create a value from an array such as toArray() returns, for example decoded JSON or form
     * input: a numeric "value", a "unit" symbol, and optionally a "type" (a UnitType value).
     *
     * @param  array<mixed>  $data
     *
     * @throws InvalidValueException when the value is missing, not numeric, or not finite, the
     *                               unit is missing or not a string, or the type is not a UnitType value
     */
    public static function fromArray(array $data): self
    {
        $value = $data['value'] ?? null;

        if (! is_int($value) && ! is_float($value) && ! (is_string($value) && is_numeric($value))) {
            throw new InvalidValueException('Expected a numeric "value", got '.get_debug_type($value).'.');
        }

        $unit = $data['unit'] ?? null;

        if (! is_string($unit)) {
            throw new InvalidValueException('Expected a "unit" symbol, got '.get_debug_type($unit).'.');
        }

        $type = $data['type'] ?? null;

        if ($type !== null) {
            $type = is_string($type) ? UnitType::tryFrom($type) : null;

            if ($type === null) {
                throw new InvalidValueException('Expected "type" to be one of '.implode(', ', array_column(UnitType::cases(), 'value')).'.');
            }
        }

        return new self((float) $value, $unit, $type);
    }

    /**
     * The value in the standard metric unit of its type, as used by IAPWS-IF97.
     *
     * @throws InvalidValueException when the converted value overflows
     */
    public function toStandard(): float
    {
        $standard = $this->definition()->toStandard($this->value);

        if (! is_finite($standard)) {
            throw new InvalidValueException("{$this->format()} is too large to convert to {$this->type->standardUnit()}.");
        }

        return $standard;
    }

    /**
     * The same quantity in another unit of the same type.
     *
     * @throws InvalidValueException when the value overflows in the standard unit or the new unit
     * @throws UnknownUnitException when no unit has the symbol
     * @throws UnitTypeMismatchException when the unit is not of this value's type
     */
    public function to(string|MeasurementUnit $unit): self
    {
        return self::fromStandard($this->toStandard(), $this->type, $unit);
    }

    /**
     * The same quantity in the standard unit of its type.
     *
     * @throws InvalidValueException when the value overflows in the standard unit
     */
    public function toStandardUnit(): self
    {
        return $this->to($this->type->standardUnit());
    }

    /**
     * @throws UnitTypeMismatchException when the value is not of the given type
     */
    public function assertType(UnitType $type): self
    {
        if ($this->type !== $type) {
            throw new UnitTypeMismatchException('Expected a value of '.strtolower($type->label()).', got '.strtolower($this->type->label())." in {$this->unit}.");
        }

        return $this;
    }

    public function definition(): Unit
    {
        return Units::find($this->unit, $this->type);
    }

    /**
     * The unit as an enum case of its type's unit enum.
     */
    public function measurementUnit(): MeasurementUnit
    {
        return $this->type->unitEnum()::from($this->unit);
    }

    /**
     * The value and unit for display. Without a number of decimals, the value uses PHP's float to
     * string conversion, which rounds to the "precision" ini setting (14 significant digits by
     * default) and may use exponent notation.
     */
    public function format(?int $decimals = null): string
    {
        $value = $decimals === null ? (string) $this->value : number_format($this->value, $decimals, '.', '');

        return match ($this->unit) {
            'fraction' => $value,
            '%' => "{$value}%",
            default => "{$value} {$this->unit}",
        };
    }

    /**
     * @return array{value: float, unit: string, type: string}
     */
    public function toArray(): array
    {
        return ['value' => $this->value, 'unit' => $this->unit, 'type' => $this->type->value];
    }

    /**
     * @return array{value: float, unit: string, type: string}
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    public function __toString(): string
    {
        return $this->format();
    }
}
