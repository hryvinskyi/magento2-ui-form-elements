<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalInterfaceFactory;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalReason;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterfaceFactory;

/**
 * Creates what reading settings results in through the factories Magento generates
 *
 * The codes go in a list of their own, beside the values: the container takes an array with a key `argument` or
 * `instance` for a piece of its configuration, and a setting may be called so.
 */
class ReadingFactoryAdapter implements ReadingFactoryInterface
{
    /**
     * @param SettingValuesInterfaceFactory $values
     * @param SettingRefusalInterfaceFactory $refusals
     */
    public function __construct(
        private readonly SettingValuesInterfaceFactory $values,
        private readonly SettingRefusalInterfaceFactory $refusals
    ) {
    }

    /**
     * @inheritDoc
     */
    public function values(array $values, array $offered, array $refusals): SettingValuesInterface
    {
        return $this->values->create([
            'codes' => array_keys($values),
            'values' => array_values($values),
            'offered' => $offered,
            'refusals' => $refusals,
        ]);
    }

    /**
     * @inheritDoc
     */
    public function refusal(string $code, SettingRefusalReason $reason, string $sentence): SettingRefusalInterface
    {
        return $this->refusals->create(['code' => $code, 'reason' => $reason, 'sentence' => $sentence]);
    }
}
