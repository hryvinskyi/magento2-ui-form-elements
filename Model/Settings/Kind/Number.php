<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings\Kind;

use Hryvinskyi\UiFormElements\Api\Exception\SettingValueRefusedException;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingKindInterface;

/**
 * A number within the limits of its setting
 *
 * A whole number is given as an int, however it was written.
 */
class Number implements SettingKindInterface
{
    /**
     * @inheritDoc
     */
    public function read(SettingInterface $setting, mixed $value): int|float
    {
        if (!is_int($value) && !is_float($value)) {
            throw new SettingValueRefusedException();
        }

        $number = $this->toWhole($value) ?? $value;
        $limits = $setting->getLimits();
        $least = $limits?->getLeast();
        $most = $limits?->getMost();
        if (($least !== null && $number < $least) || ($most !== null && $number > $most)) {
            throw new SettingValueRefusedException($this->describeRange($setting->getLabel(), $least, $most));
        }
        if (is_int($limits?->getStep()) && !is_int($number)) {
            throw new SettingValueRefusedException(
                (string) __('“%1” takes whole numbers only.', $setting->getLabel())
            );
        }

        return $number;
    }

    /**
     * Get a number as an int
     *
     * @param int|float $value
     * @return int|null null when it is not whole, or too great to be one
     */
    private function toWhole(int|float $value): ?int
    {
        return floor($value) === (float) $value && abs($value) < PHP_INT_MAX ? (int) $value : null;
    }

    /**
     * Say between which numbers a value has to be
     *
     * @param string $label
     * @param int|float|null $least
     * @param int|float|null $most
     * @return string
     */
    private function describeRange(string $label, int|float|null $least, int|float|null $most): string
    {
        if ($least === null) {
            return (string) __('“%1” takes a number of %2 or less.', $label, $most);
        }
        if ($most === null) {
            return (string) __('“%1” takes a number of %2 or more.', $label, $least);
        }

        return (string) __('“%1” takes a number from %2 to %3.', $label, $least, $most);
    }
}
