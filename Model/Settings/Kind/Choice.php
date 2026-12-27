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
 * A choice among options: the value of one of them
 *
 * An option that is not offered now is still a value the setting has.
 */
class Choice implements SettingKindInterface
{
    /**
     * @inheritDoc
     */
    public function read(SettingInterface $setting, mixed $value): string
    {
        foreach ($setting->getOptions() as $option) {
            if ($option->getValue() === $value) {
                return $value;
            }
        }

        throw new SettingValueRefusedException();
    }
}
