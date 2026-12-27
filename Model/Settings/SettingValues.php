<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\Screen;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterface;

/**
 * The values of settings, each asked for in the form it has
 */
class SettingValues implements SettingValuesInterface
{
    /**
     * @var array<string,mixed>
     */
    private readonly array $all;

    /**
     * @param list<string> $codes the codes of the settings
     * @param list<mixed> $values the value of each of them, in the same order
     * @param list<string> $offered the codes of the settings that are offered
     * @param list<SettingRefusalInterface> $refusals
     */
    public function __construct(
        array $codes,
        array $values,
        private readonly array $offered,
        private readonly array $refusals
    ) {
        $this->all = array_combine($codes, $values);
    }

    /**
     * @inheritDoc
     */
    public function getAll(): array
    {
        return $this->all;
    }

    /**
     * @inheritDoc
     */
    public function getRefusals(): array
    {
        return $this->refusals;
    }

    /**
     * @inheritDoc
     */
    public function isOffered(string $code): bool
    {
        $this->get($code);

        return in_array($code, $this->offered, true);
    }

    /**
     * @inheritDoc
     */
    public function get(string $code): mixed
    {
        if (!array_key_exists($code, $this->all)) {
            throw new \LogicException(sprintf('No setting "%s" was described.', $code));
        }

        return $this->all[$code];
    }

    /**
     * @inheritDoc
     */
    public function getText(string $code): string
    {
        $value = $this->get($code);

        return is_string($value) ? $value : $this->refuse($code, 'a text');
    }

    /**
     * @inheritDoc
     */
    public function isOn(string $code): bool
    {
        $value = $this->get($code);

        return is_bool($value) ? $value : $this->refuse($code, 'a yes or no');
    }

    /**
     * @inheritDoc
     */
    public function getNumber(string $code): int|float
    {
        $value = $this->get($code);

        return is_int($value) || is_float($value) ? $value : $this->refuse($code, 'a number');
    }

    /**
     * @inheritDoc
     */
    public function getWhole(string $code): int
    {
        $value = $this->get($code);

        return is_int($value) ? $value : $this->refuse($code, 'a whole number');
    }

    /**
     * @inheritDoc
     */
    public function getId(string $code): ?int
    {
        $value = $this->get($code);

        return $value === null || is_int($value) ? $value : $this->refuse($code, 'an id');
    }

    /**
     * @inheritDoc
     */
    public function getIds(string $code): array
    {
        $value = $this->get($code);
        $ids = is_array($value) ? array_values(array_filter($value, is_int(...))) : [];

        return $ids === $value ? $ids : $this->refuse($code, 'a list of ids');
    }

    /**
     * @inheritDoc
     */
    public function getTexts(string $code): array
    {
        $value = $this->get($code);
        $texts = is_array($value) ? array_values(array_filter($value, is_string(...))) : [];

        return $texts === $value ? $texts : $this->refuse($code, 'a list of texts');
    }

    /**
     * @inheritDoc
     */
    public function getNumberFor(string $code, Screen $screen): int|float
    {
        $value = $this->getFor($code, $screen);

        return is_int($value) || is_float($value) ? $value : $this->refuse($code, 'a number for each screen');
    }

    /**
     * @inheritDoc
     */
    public function getTextFor(string $code, Screen $screen): string
    {
        $value = $this->getFor($code, $screen);

        return is_string($value) ? $value : $this->refuse($code, 'a choice for each screen');
    }

    /**
     * Get the value of one screen
     *
     * @param string $code
     * @param Screen $screen
     * @return mixed null when the setting has no value for each screen
     */
    private function getFor(string $code, Screen $screen): mixed
    {
        $value = $this->get($code);

        return is_array($value) ? $value[$screen->value] ?? null : null;
    }

    /**
     * Stop a program that asks for a form the value does not have
     *
     * @param string $code
     * @param string $form
     * @return never
     * @throws \LogicException
     */
    private function refuse(string $code, string $form): never
    {
        throw new \LogicException(sprintf('The value of the setting "%s" is not %s.', $code, $form));
    }
}
