<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * The values of settings after they were read against their description
 *
 * Every described setting has a value. Asking for a setting that was not described, or for a form its value does not
 * have, is a fault of the program and throws a `\LogicException`.
 *
 * @api
 */
interface SettingValuesInterface
{
    /**
     * Get every value by the code of its setting, in the order of the description
     *
     * @return array<string,mixed>
     */
    public function getAll(): array;

    /**
     * Get what was refused: names no setting has, and values their settings cannot take
     *
     * @return list<SettingRefusalInterface>
     */
    public function getRefusals(): array;

    /**
     * Whether a setting is offered with these values, that is, whether it does something
     *
     * @param string $code
     * @return bool
     */
    public function isOffered(string $code): bool;

    /**
     * Get a value in the form its kind gives it
     *
     * @param string $code
     * @return mixed
     */
    public function get(string $code): mixed;

    /**
     * Get a value that is one text: a choice, a text, a folder, a day, a position, conditions
     *
     * @param string $code
     * @return string
     */
    public function getText(string $code): string;

    /**
     * Get the value of a switch
     *
     * @param string $code
     * @return bool
     */
    public function isOn(string $code): bool;

    /**
     * Get a number
     *
     * @param string $code
     * @return int|float
     */
    public function getNumber(string $code): int|float;

    /**
     * Get a number of a setting that takes whole ones only
     *
     * @param string $code
     * @return int
     */
    public function getWhole(string $code): int;

    /**
     * Get the id of the one thing that was chosen
     *
     * @param string $code
     * @return int|null null when nothing was
     */
    public function getId(string $code): ?int;

    /**
     * Get the ids of the things that were chosen, in the chosen order
     *
     * @param string $code
     * @return list<int>
     */
    public function getIds(string $code): array;

    /**
     * Get a list of words
     *
     * @param string $code
     * @return list<string>
     */
    public function getTexts(string $code): array;

    /**
     * Get the number of one screen
     *
     * @param string $code
     * @param Screen $screen
     * @return int|float
     */
    public function getNumberFor(string $code, Screen $screen): int|float;

    /**
     * Get the choice of one screen
     *
     * @param string $code
     * @param Screen $screen
     * @return string
     */
    public function getTextFor(string $code, Screen $screen): string;
}
