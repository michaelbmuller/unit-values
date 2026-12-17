<?php

namespace UnitValues\Enums;

use UnitValues\Unit;
use UnitValues\Units;

/**
 * Looks up a unit enum case's definition in the unit registry.
 *
 * @internal Not part of the public API; it may change in any release.
 */
trait IsMeasurementUnit
{
    public function definition(): Unit
    {
        return Units::find($this->value, $this->type());
    }

    public function symbol(): string
    {
        return $this->value;
    }
}
