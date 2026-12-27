<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalReason;

/**
 * One value that was not taken, and why
 */
class SettingRefusal implements SettingRefusalInterface
{
    /**
     * @param string $code
     * @param SettingRefusalReason $reason
     * @param string $sentence
     */
    public function __construct(
        private readonly string $code,
        private readonly SettingRefusalReason $reason,
        private readonly string $sentence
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
    public function getReason(): SettingRefusalReason
    {
        return $this->reason;
    }

    /**
     * @inheritDoc
     */
    public function getSentence(): string
    {
        return $this->sentence;
    }
}
