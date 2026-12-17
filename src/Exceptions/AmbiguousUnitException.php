<?php

namespace UnitValues\Exceptions;

/**
 * Thrown when a unit symbol belongs to several unit types and no unit type is given.
 */
class AmbiguousUnitException extends UnitException {}
