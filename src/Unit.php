<?php

namespace UnitValues;

/**
 * A measurement unit and its conversion to the standard unit of its type:
 * standard = (value + offset) × factor.
 */
final readonly class Unit
{
    /**
     * @param  list<string>  $aliases  other ways of writing the symbol
     */
    public function __construct(
        public UnitType $type,
        public string $symbol,
        public string $name,
        public float $factor,
        public float $offset = 0.0,
        public array $aliases = [],
    ) {}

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
