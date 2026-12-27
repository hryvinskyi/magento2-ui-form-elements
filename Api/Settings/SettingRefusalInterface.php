<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * One value that was not taken
 *
 * @api
 */
interface SettingRefusalInterface
{
    /**
     * Get the name the value was given under
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get what was wrong
     *
     * @return SettingRefusalReason
     */
    public function getReason(): SettingRefusalReason;

    /**
     * Get the sentence for the person who gave the value, translated
     *
     * @return string
     */
    public function getSentence(): string;
}
