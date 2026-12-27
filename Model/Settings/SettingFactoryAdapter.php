<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterfaceFactory;
use Hryvinskyi\UiFormElements\Api\Settings\SettingFactoryInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterfaceFactory;
use Hryvinskyi\UiFormElements\Api\Settings\SettingLimitsInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingLimitsInterfaceFactory;
use Hryvinskyi\UiFormElements\Api\Settings\SettingOptionInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingOptionInterfaceFactory;

/**
 * Creates the descriptions of settings through the factories Magento generates
 */
class SettingFactoryAdapter implements SettingFactoryInterface
{
    /**
     * @param SettingInterfaceFactory $settings
     * @param SettingOptionInterfaceFactory $options
     * @param SettingConditionInterfaceFactory $conditions
     * @param SettingLimitsInterfaceFactory $limits
     */
    public function __construct(
        private readonly SettingInterfaceFactory $settings,
        private readonly SettingOptionInterfaceFactory $options,
        private readonly SettingConditionInterfaceFactory $conditions,
        private readonly SettingLimitsInterfaceFactory $limits
    ) {
    }

    /**
     * @inheritDoc
     */
    public function setting(
        string $code,
        string $kind,
        string $label,
        mixed $default,
        array $options = [],
        ?SettingLimitsInterface $limits = null,
        string $help = '',
        string $placeholder = '',
        string $suffix = '',
        bool $monospace = false,
        string $group = '',
        array $shownWhen = [],
        ?string $unavailable = null
    ): SettingInterface {
        return $this->settings->create([
            'code' => $code,
            'kind' => $kind,
            'label' => $label,
            'default' => $default,
            'options' => $options,
            'limits' => $limits,
            'help' => $help,
            'placeholder' => $placeholder,
            'suffix' => $suffix,
            'monospace' => $monospace,
            'group' => $group,
            'conditions' => $shownWhen,
            'unavailable' => $unavailable,
        ]);
    }

    /**
     * @inheritDoc
     */
    public function option(
        string $value,
        string $label,
        string $description = '',
        string $icon = '',
        string $note = '',
        array $shownWhen = []
    ): SettingOptionInterface {
        return $this->options->create([
            'value' => $value,
            'label' => $label,
            'description' => $description,
            'icon' => $icon,
            'note' => $note,
            'conditions' => $shownWhen,
        ]);
    }

    /**
     * @inheritDoc
     */
    public function condition(string $setting, array $values): SettingConditionInterface
    {
        return $this->conditions->create(['setting' => $setting, 'values' => $values]);
    }

    /**
     * @inheritDoc
     */
    public function limits(
        int|float|null $least = null,
        int|float|null $most = null,
        int|float|null $step = null
    ): SettingLimitsInterface {
        return $this->limits->create(['least' => $least, 'most' => $most, 'step' => $step]);
    }
}
