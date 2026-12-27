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
 * A text, no longer than the limits of its setting allow
 */
class Text implements SettingKindInterface
{
    /**
     * @inheritDoc
     */
    public function read(SettingInterface $setting, mixed $value): string
    {
        if (!is_string($value)) {
            throw new SettingValueRefusedException();
        }

        $most = $setting->getLimits()?->getMost();
        if ($most !== null && mb_strlen($value) > $most) {
            throw new SettingValueRefusedException(
                (string) __('“%1” takes %2 characters at most.', $setting->getLabel(), $most)
            );
        }

        return $value;
    }
}
