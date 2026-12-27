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
 * The tree of the expression builder, as the text the builder gives
 *
 * Only the root is looked at: who evaluates the tree knows its fields and operators, and validates them.
 */
class Conditions implements SettingKindInterface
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

        $root = json_decode($value, true);

        return is_array($root) && is_string($root['type'] ?? null)
            ? $value
            : throw new SettingValueRefusedException();
    }
}
