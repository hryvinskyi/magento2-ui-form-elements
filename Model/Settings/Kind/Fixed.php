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
 * A value nobody can change
 */
class Fixed implements SettingKindInterface
{
    /**
     * @inheritDoc
     */
    public function read(SettingInterface $setting, mixed $value): mixed
    {
        return $value === $setting->getDefault() ? $value : throw new SettingValueRefusedException();
    }
}
