<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingLimitsInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingOptionInterface;

/**
 * The description of one setting
 */
class Setting implements SettingInterface
{
    /**
     * @param string $code
     * @param string $kind
     * @param string $label
     * @param mixed $default
     * @param list<SettingOptionInterface> $options
     * @param SettingLimitsInterface|null $limits
     * @param string $help
     * @param string $placeholder
     * @param string $suffix
     * @param bool $monospace
     * @param string $group
     * @param list<SettingConditionInterface> $conditions
     * @param string|null $unavailable
     */
    public function __construct(
        private readonly string $code,
        private readonly string $kind,
        private readonly string $label,
        private readonly mixed $default = null,
        private readonly array $options = [],
        private readonly ?SettingLimitsInterface $limits = null,
        private readonly string $help = '',
        private readonly string $placeholder = '',
        private readonly string $suffix = '',
        private readonly bool $monospace = false,
        private readonly string $group = '',
        private readonly array $conditions = [],
        private readonly ?string $unavailable = null
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * @inheritDoc
     */
    public function getKind(): string
    {
        return $this->kind;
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
    public function getDefault(): mixed
    {
        return $this->default;
    }

    /**
     * @inheritDoc
     */
    public function getOptions(): array
    {
        return $this->options;
    }

    /**
     * @inheritDoc
     */
    public function getLimits(): ?SettingLimitsInterface
    {
        return $this->limits;
    }

    /**
     * @inheritDoc
     */
    public function getHelp(): string
    {
        return $this->help;
    }

    /**
     * @inheritDoc
     */
    public function getPlaceholder(): string
    {
        return $this->placeholder;
    }

    /**
     * @inheritDoc
     */
    public function getSuffix(): string
    {
        return $this->suffix;
    }

    /**
     * @inheritDoc
     */
    public function isMonospace(): bool
    {
        return $this->monospace;
    }

    /**
     * @inheritDoc
     */
    public function getGroup(): string
    {
        return $this->group;
    }

    /**
     * @inheritDoc
     */
    public function getConditions(): array
    {
        return $this->conditions;
    }

    /**
     * @inheritDoc
     */
    public function getUnavailable(): ?string
    {
        return $this->unavailable;
    }
}
