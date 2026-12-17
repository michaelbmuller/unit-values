<?php

namespace UnitValues;

use UnitValues\Exceptions\InvalidValueException;

/**
 * A measurement unit and its conversion to the standard unit of its type:
 * standard = (value + offset) × factor.
 */
final readonly class Unit
{
    /**
     * @param  list<string>  $aliases  other ways of writing the symbol
     *
     * @throws InvalidValueException when the factor is zero or not finite, or the offset is not finite
     */
    public function __construct(
        public UnitType $type,
        public string $symbol,
        public string $name,
        public float $factor,
        public float $offset = 0.0,
        public array $aliases = [],
    ) {
        if (! is_finite($factor) || $factor === 0.0 || ! is_finite($offset)) {
            throw new InvalidValueException("The unit {$symbol} needs a finite, non-zero factor and a finite offset.");
        }
    }

    public function toStandard(float $value): float
    {
        return ($value + $this->offset) * $this->factor;
    }

    public function fromStandard(float $standardValue): float
    {
        return $standardValue / $this->factor - $this->offset;
    }

    public function isStandard(): bool
    {
        return $this->symbol === $this->type->standardUnit();
    }
}
