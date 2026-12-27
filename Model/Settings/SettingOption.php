<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingOptionInterface;

/**
 * One of the options of a setting
 */
class SettingOption implements SettingOptionInterface
{
    /**
     * @param string $value
     * @param string $label
     * @param string $description
     * @param string $icon
     * @param string $note
     * @param list<SettingConditionInterface> $conditions
     */
    public function __construct(
        private readonly string $value,
        private readonly string $label,
        private readonly string $description = '',
        private readonly string $icon = '',
        private readonly string $note = '',
        private readonly array $conditions = []
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * @inheritDoc
     */
    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @inheritDoc
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @inheritDoc
     */
    public function getIcon(): string
    {
        return $this->icon;
    }

    /**
     * @inheritDoc
     */
    public function getNote(): string
    {
        return $this->note;
    }

    /**
     * @inheritDoc
     */
    public function getConditions(): array
    {
        return $this->conditions;
    }
}
