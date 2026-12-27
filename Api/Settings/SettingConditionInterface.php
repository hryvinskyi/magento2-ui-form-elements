<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * Something that has to be so for a setting or an option to be offered: another setting has one of some values
 *
 * The name may also be that of a fact the reader is given beside the settings.
 *
 * @api
 */
interface SettingConditionInterface
{
    /**
     * Get the code of the setting, or the name of the fact, that is asked about
     *
     * @return string
     */
    public function getSetting(): string;

    /**
     * Get the values of which it has to have one
     *
     * @return list<string|bool|int>
     */
    public function getValues(): array;

    /**
     * Whether it is so
     *
     * @param array<string,mixed> $known values and facts by their names
     * @return bool false also when nothing is known under the name
     */
    public function isMet(array $known): bool;
}
