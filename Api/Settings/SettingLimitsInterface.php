<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * The limits of a number, or the number of characters of a text
 *
 * For a number: the least, the most and how far one press of the control moves it. A number between two steps can
 * still be typed, but where the step is whole, only whole numbers are taken. For a text only the most counts.
 *
 * @api
 */
interface SettingLimitsInterface
{
    /**
     * Get the least number that is taken
     *
     * @return int|float|null null without a least one
     */
    public function getLeast(): int|float|null;

    /**
     * Get the greatest number that is taken, or the most characters of a text
     *
     * @return int|float|null null without a greatest one
     */
    public function getMost(): int|float|null;

    /**
     * Get how far one press moves a number
     *
     * @return int|float|null an int takes whole numbers only; null leaves the step to the control
     */
    public function getStep(): int|float|null;
}
