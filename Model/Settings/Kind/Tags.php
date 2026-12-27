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
 * Words added one by one, each once and none empty
 */
class Tags implements SettingKindInterface
{
    /**
     * @inheritDoc
     *
     * @return list<string>
     */
    public function read(SettingInterface $setting, mixed $value): array
    {
        if (!is_array($value)) {
            throw new SettingValueRefusedException();
        }

        $words = [];
        foreach ($value as $word) {
            $words[] = is_string($word) ? trim($word) : throw new SettingValueRefusedException();
        }

        return array_values(array_unique(array_filter($words, static fn (string $word): bool => $word !== '')));
    }
}
