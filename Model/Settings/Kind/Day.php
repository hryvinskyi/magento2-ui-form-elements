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
 * A day of the calendar as `Y-m-d`, or '' for none
 */
class Day implements SettingKindInterface
{
    /**
     * @inheritDoc
     */
    public function read(SettingInterface $setting, mixed $value): string
    {
        if (!is_string($value)) {
            throw new SettingValueRefusedException();
        }
        if ($value === '') {
            return $value;
        }

        return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $parts) === 1
            && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
            ? $value
            : throw new SettingValueRefusedException();
    }
}
