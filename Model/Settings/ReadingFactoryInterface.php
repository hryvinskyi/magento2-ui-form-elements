<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalReason;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterface;

/**
 * Creates what reading settings results in
 */
interface ReadingFactoryInterface
{
    /**
     * Create the values that were read
     *
     * @param array<string,mixed> $values by the codes of their settings
     * @param list<string> $offered the codes of the settings that are offered
     * @param list<SettingRefusalInterface> $refusals
     * @return SettingValuesInterface
     */
    public function values(array $values, array $offered, array $refusals): SettingValuesInterface;

    /**
     * Create the note about a value that was not taken
     *
     * @param string $code
     * @param SettingRefusalReason $reason
     * @param string $sentence translated
     * @return SettingRefusalInterface
     */
    public function refusal(string $code, SettingRefusalReason $reason, string $sentence): SettingRefusalInterface;
}
