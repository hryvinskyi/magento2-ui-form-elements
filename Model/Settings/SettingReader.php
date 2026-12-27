<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Exception\SettingValueRefusedException;
use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingKindInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingReaderInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalReason;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterface;

/**
 * Reads values against the description of their settings, each by the kind the setting names
 */
class SettingReader implements SettingReaderInterface
{
    /**
     * @var array<string,SettingKindInterface>
     */
    private readonly array $kinds;

    /**
     * @param ReadingFactoryInterface $reading
     * @param array<array-key,mixed> $kinds by the code the descriptions name
     * @throws \InvalidArgumentException when an item is not a kind
     */
    public function __construct(
        private readonly ReadingFactoryInterface $reading,
        array $kinds = []
    ) {
        $typed = [];
        foreach ($kinds as $code => $kind) {
            if (!$kind instanceof SettingKindInterface) {
                throw new \InvalidArgumentException(sprintf(
                    'The kind of setting "%s" does not implement %s.',
                    $code,
                    SettingKindInterface::class
                ));
            }
            $typed[(string) $code] = $kind;
        }
        $this->kinds = $typed;
    }

    /**
     * @inheritDoc
     */
    public function read(array $settings, array $given, array $facts = []): SettingValuesInterface
    {
        $values = [];
        $refusals = [];
        foreach ($settings as $setting) {
            $code = $setting->getCode();
            $kind = $this->getKind($setting);
            $values[$code] = $setting->getDefault();
            if (!array_key_exists($code, $given)) {
                continue;
            }
            try {
                $values[$code] = $kind->read($setting, $given[$code]);
            } catch (SettingValueRefusedException $refused) {
                $refusals[] = $this->reading->refusal(
                    $code,
                    SettingRefusalReason::WrongValue,
                    $refused->getSentence() ?? (string) __('“%1” cannot take this value.', $setting->getLabel())
                );
            }
        }
        foreach (array_keys(array_diff_key($given, $values)) as $name) {
            $refusals[] = $this->reading->refusal(
                (string) $name,
                SettingRefusalReason::Unknown,
                (string) __('There is no setting “%1”.', (string) $name)
            );
        }

        $offered = [];
        foreach ($settings as $setting) {
            $code = $setting->getCode();
            $values[$code] = $this->replaceWithOffered($setting, $values[$code], $values + $facts);
        }
        foreach ($settings as $setting) {
            if ($this->isMet($setting->getConditions(), $values + $facts)) {
                $offered[] = $setting->getCode();
            }
        }

        return $this->reading->values($values, $offered, $refusals);
    }

    /**
     * Get the kind a setting names
     *
     * @param SettingInterface $setting
     * @return SettingKindInterface
     * @throws \LogicException when nobody registered it
     */
    private function getKind(SettingInterface $setting): SettingKindInterface
    {
        return $this->kinds[$setting->getKind()] ?? throw new \LogicException(sprintf(
            'The setting "%s" is of the kind "%s", which nobody registered.',
            $setting->getCode(),
            $setting->getKind()
        ));
    }

    /**
     * Give the first option that is offered in place of one that is not
     *
     * @param SettingInterface $setting
     * @param mixed $value of one choice, or of the choice of each screen
     * @param array<string,mixed> $known
     * @return mixed the value itself when it is offered, or is not the value of an option
     */
    private function replaceWithOffered(SettingInterface $setting, mixed $value, array $known): mixed
    {
        if (is_array($value)) {
            return array_map(fn (mixed $one): mixed => $this->replaceWithOffered($setting, $one, $known), $value);
        }

        $first = null;
        $hidden = false;
        foreach ($setting->getOptions() as $option) {
            $isOffered = $this->isMet($option->getConditions(), $known);
            $hidden = $hidden || (!$isOffered && $option->getValue() === $value);
            $first ??= $isOffered ? $option->getValue() : null;
        }

        return $hidden && $first !== null ? $first : $value;
    }

    /**
     * Whether all conditions are met
     *
     * @param list<SettingConditionInterface> $conditions
     * @param array<string,mixed> $known
     * @return bool
     */
    private function isMet(array $conditions, array $known): bool
    {
        foreach ($conditions as $condition) {
            if (!$condition->isMet($known)) {
                return false;
            }
        }

        return true;
    }
}
