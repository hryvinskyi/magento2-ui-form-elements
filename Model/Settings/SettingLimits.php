<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingLimitsInterface;

/**
 * The limits of a number, or of the characters of a text
 */
class SettingLimits implements SettingLimitsInterface
{
    /**
     * @param int|float|null $least
     * @param int|float|null $most
     * @param int|float|null $step
     */
    public function __construct(
        private readonly int|float|null $least = null,
        private readonly int|float|null $most = null,
        private readonly int|float|null $step = null
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getLeast(): int|float|null
    {
        return $this->least;
    }

    /**
     * @inheritDoc
     */
    public function getMost(): int|float|null
    {
        return $this->most;
    }

    /**
     * @inheritDoc
     */
    public function getStep(): int|float|null
    {
        return $this->step;
    }
}
