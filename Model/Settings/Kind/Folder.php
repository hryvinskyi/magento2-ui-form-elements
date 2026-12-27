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
 * The path of a folder from the media directory, which never leads out of it
 */
class Folder implements SettingKindInterface
{
    /**
     * @inheritDoc
     */
    public function read(SettingInterface $setting, mixed $value): string
    {
        if (!is_string($value) || strpbrk($value, "\\\0") !== false) {
            throw new SettingValueRefusedException();
        }
        if ($value !== '' && array_intersect(explode('/', $value), ['', '.', '..']) !== []) {
            throw new SettingValueRefusedException();
        }

        return $value;
    }
}
