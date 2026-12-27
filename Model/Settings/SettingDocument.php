<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingDocumentInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingLimitsInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingOptionInterface;

/**
 * Writes the description of settings as plain data
 */
class SettingDocument implements SettingDocumentInterface
{
    /**
     * @inheritDoc
     */
    public function describe(array $settings): array
    {
        return array_map(
            fn (SettingInterface $setting): array => [
                'code' => $setting->getCode(),
                'kind' => $setting->getKind(),
                'label' => $setting->getLabel(),
                'default' => $setting->getDefault(),
                'options' => $this->describeOptions($setting->getOptions()),
                'limits' => $this->describeLimits($setting->getLimits()),
                'help' => $setting->getHelp(),
                'placeholder' => $setting->getPlaceholder(),
                'suffix' => $setting->getSuffix(),
                'monospace' => $setting->isMonospace(),
                'group' => $setting->getGroup(),
                'shownWhen' => $this->describeConditions($setting->getConditions()),
                'unavailable' => $setting->getUnavailable(),
            ],
            $settings
        );
    }

    /**
     * Describe the options of a setting
     *
     * @param list<SettingOptionInterface> $options
     * @return list<array{
     *     value: string,
     *     label: string,
     *     description: string,
     *     icon: string,
     *     note: string,
     *     shownWhen: list<array{setting: string, values: list<string|bool|int>}>
     * }>
     */
    private function describeOptions(array $options): array
    {
        return array_map(
            fn (SettingOptionInterface $option): array => [
                'value' => $option->getValue(),
                'label' => $option->getLabel(),
                'description' => $option->getDescription(),
                'icon' => $option->getIcon(),
                'note' => $option->getNote(),
                'shownWhen' => $this->describeConditions($option->getConditions()),
            ],
            $options
        );
    }

    /**
     * Describe the limits of a setting
     *
     * @param SettingLimitsInterface|null $limits
     * @return array{least: int|float|null, most: int|float|null, step: int|float|null}|null
     */
    private function describeLimits(?SettingLimitsInterface $limits): ?array
    {
        return $limits === null ? null : [
            'least' => $limits->getLeast(),
            'most' => $limits->getMost(),
            'step' => $limits->getStep(),
        ];
    }

    /**
     * Describe conditions
     *
     * @param list<SettingConditionInterface> $conditions
     * @return list<array{setting: string, values: list<string|bool|int>}>
     */
    private function describeConditions(array $conditions): array
    {
        return array_map(
            static fn (SettingConditionInterface $condition): array => [
                'setting' => $condition->getSetting(),
                'values' => $condition->getValues(),
            ],
            $conditions
        );
    }
}
