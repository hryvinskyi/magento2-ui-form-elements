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
 * The ids of the things that were chosen, in the chosen order and each once
 */
class SeveralIds implements SettingKindInterface
{
    /**
     * @inheritDoc
     *
     * @return list<int>
     */
    public function read(SettingInterface $setting, mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new SettingValueRefusedException();
        }

        $ids = [];
        foreach ($value as $id) {
            $ids[] = is_int($id) && $id > 0 ? $id : throw new SettingValueRefusedException();
        }

        return array_values(array_unique($ids));
    }
}
