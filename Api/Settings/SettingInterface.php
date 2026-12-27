<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * One setting as data: what it is called, which control draws it, what it may hold and when it is there
 *
 * A thing with settings of its own (a source of items, a way to show them) describes them with these and brings no
 * form. A page draws each by its kind, and `SettingReaderInterface` reads the values a person gave against the same
 * description. Every text a person reads is translated when the description is made.
 *
 * @api
 */
interface SettingInterface
{
    /**
     * Get the name the value is stored under
     *
     * @return string unique among the settings that are read together
     */
    public function getCode(): string;

    /**
     * Get the code of the kind, which decides the control and the values
     *
     * @return string one of the codes of `SettingKindInterface`, or of a kind another module registers
     */
    public function getKind(): string;

    /**
     * Get the name a person reads
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get the value of a setting nobody has changed, in the form its kind gives values
     *
     * @return mixed
     */
    public function getDefault(): mixed;

    /**
     * Get what can be chosen, for a kind that chooses among options
     *
     * @return list<SettingOptionInterface>
     */
    public function getOptions(): array;

    /**
     * Get the limits of a number or of a text
     *
     * @return SettingLimitsInterface|null null without limits
     */
    public function getLimits(): ?SettingLimitsInterface;

    /**
     * Get the sentence under the control
     *
     * @return string '' without one
     */
    public function getHelp(): string;

    /**
     * Get what an empty text control shows
     *
     * @return string '' for nothing
     */
    public function getPlaceholder(): string;

    /**
     * Get the words after a number, such as its unit
     *
     * @return string '' for nothing
     */
    public function getSuffix(): string;

    /**
     * Whether a text is drawn in letters of one width, as code is
     *
     * @return bool
     */
    public function isMonospace(): bool;

    /**
     * Get the code of the group the setting stands in, such as a tab
     *
     * @return string '' without a group; the page that draws the groups names them
     */
    public function getGroup(): string;

    /**
     * Get what has to be so for the setting to be offered; all of it
     *
     * A setting that would do nothing is not drawn, and keeps its value meanwhile.
     *
     * @return list<SettingConditionInterface> empty when it is always offered
     */
    public function getConditions(): array;

    /**
     * Get the reason why the setting cannot be used here
     *
     * Such a setting keeps its place and its value, and is drawn switched off with this sentence as its help. It is
     * not the same as a setting that would do nothing, which is not drawn at all.
     *
     * @return string|null null when it can be used
     */
    public function getUnavailable(): ?string;
}
