<?php

namespace UnitValues;

/**
 * A unit enum case, usable anywhere a unit symbol is accepted. Its backing value is the
 * canonical symbol, and the enum determines the unit type.
 */
interface MeasurementUnit extends \BackedEnum
{
    public function type(): UnitType;

    public function definition(): Unit;

    public function symbol(): string;
}
