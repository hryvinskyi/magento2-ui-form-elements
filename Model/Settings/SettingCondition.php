<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterface;

/**
 * Another setting, or a fact, has one of some values
 */
class SettingCondition implements SettingConditionInterface
{
    /**
     * @param string $setting
     * @param list<string|bool|int> $values
     */
    public function __construct(
        private readonly string $setting,
        private readonly array $values
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getSetting(): string
    {
        return $this->setting;
    }

    /**
     * @inheritDoc
     */
    public function getValues(): array
    {
        return $this->values;
    }

    /**
     * @inheritDoc
     */
    public function isMet(array $known): bool
    {
        return array_key_exists($this->setting, $known) && in_array($known[$this->setting], $this->values, true);
    }
}
