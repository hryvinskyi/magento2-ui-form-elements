<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings\Kind;

use Hryvinskyi\UiFormElements\Api\Exception\SettingValueRefusedException;
use Hryvinskyi\UiFormElements\Api\Settings\Screen;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingKindInterface;

/**
 * A value of another kind for each screen, from the widest
 */
class EachScreen implements SettingKindInterface
{
    /**
     * @param SettingKindInterface $kind what reads the value of one screen
     */
    public function __construct(private readonly SettingKindInterface $kind)
    {
    }

    /**
     * @inheritDoc
     *
     * @return array<string,mixed>
     */
    public function read(SettingInterface $setting, mixed $value): array
    {
        if (!is_array($value) || count($value) !== count(Screen::cases())) {
            throw new SettingValueRefusedException();
        }

        $values = [];
        foreach (Screen::cases() as $screen) {
            if (!array_key_exists($screen->value, $value)) {
                throw new SettingValueRefusedException();
            }
            $values[$screen->value] = $this->kind->read($setting, $value[$screen->value]);
        }

        return $values;
    }
}
