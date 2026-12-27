<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * Creates the descriptions of settings
 *
 * @api
 */
interface SettingFactoryInterface
{
    /**
     * Create a setting; every argument is what the method of the same name in `SettingInterface` gives
     *
     * @param string $code
     * @param string $kind
     * @param string $label
     * @param mixed $default in the form the kind gives values
     * @param list<SettingOptionInterface> $options
     * @param SettingLimitsInterface|null $limits
     * @param string $help
     * @param string $placeholder
     * @param string $suffix
     * @param bool $monospace
     * @param string $group
     * @param list<SettingConditionInterface> $shownWhen all of them have to be met
     * @param string|null $unavailable
     * @return SettingInterface
     */
    public function setting(
        string $code,
        string $kind,
        string $label,
        mixed $default,
        array $options = [],
        ?SettingLimitsInterface $limits = null,
        string $help = '',
        string $placeholder = '',
        string $suffix = '',
        bool $monospace = false,
        string $group = '',
        array $shownWhen = [],
        ?string $unavailable = null
    ): SettingInterface;

    /**
     * Create an option of a setting
     *
     * @param string $value
     * @param string $label
     * @param string $description
     * @param string $icon
     * @param string $note stands in place of the setting's help while the option is chosen
     * @param list<SettingConditionInterface> $shownWhen all of them have to be met
     * @return SettingOptionInterface
     */
    public function option(
        string $value,
        string $label,
        string $description = '',
        string $icon = '',
        string $note = '',
        array $shownWhen = []
    ): SettingOptionInterface;

    /**
     * Create a condition: the setting or the fact has one of the values
     *
     * @param string $setting
     * @param list<string|bool|int> $values
     * @return SettingConditionInterface
     */
    public function condition(string $setting, array $values): SettingConditionInterface;

    /**
     * Create the limits of a number, or of the characters of a text
     *
     * @param int|float|null $least
     * @param int|float|null $most
     * @param int|float|null $step an int takes whole numbers only
     * @return SettingLimitsInterface
     */
    public function limits(
        int|float|null $least = null,
        int|float|null $most = null,
        int|float|null $step = null
    ): SettingLimitsInterface;
}
