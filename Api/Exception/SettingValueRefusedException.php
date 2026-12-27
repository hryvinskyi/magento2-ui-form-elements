<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Exception;

/**
 * A kind of setting cannot take a value
 *
 * @api
 */
class SettingValueRefusedException extends \RuntimeException
{
    /**
     * @param string|null $sentence what the person can do about it, translated; null when there is nothing more to say
     *     than that the setting cannot take the value
     */
    public function __construct(private readonly ?string $sentence = null)
    {
        parent::__construct('A setting cannot take the value.');
    }

    /**
     * Get the sentence for the person who gave the value
     *
     * @return string|null
     */
    public function getSentence(): ?string
    {
        return $this->sentence;
    }
}
