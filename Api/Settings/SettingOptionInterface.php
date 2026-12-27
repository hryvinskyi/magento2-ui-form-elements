<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * One of the options a setting chooses among
 *
 * @api
 */
interface SettingOptionInterface
{
    /**
     * Get the value that is stored
     *
     * @return string
     */
    public function getValue(): string;

    /**
     * Get the name a person reads, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get the line under the name, for the kinds that draw options as cards; translated
     *
     * @return string '' without one
     */
    public function getDescription(): string;

    /**
     * Get the name of the glyph drawn with the option
     *
     * @return string '' without one
     */
    public function getIcon(): string;

    /**
     * Get the sentence that stands in place of the setting's help while this option is chosen; translated
     *
     * @return string '' when the setting's own help stays
     */
    public function getNote(): string;

    /**
     * Get what has to be so for the option to be offered; all of it
     *
     * @return list<SettingConditionInterface> empty when it is always offered
     */
    public function getConditions(): array;
}
