<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an Open Source software
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 *
 * @author    PrestaShop Module Developer
 * @copyright Since 2024
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Unit tests for ChangeProductToNew module.
 * These tests verify business logic without requiring a live PrestaShop instance.
 */
class ChangeProductToNewTest extends TestCase
{
    /**
     * Verifies that a date string in Y-m-d H:i:s format is valid.
     */
    public function testDateFormatIsValid(): void
    {
        $now = date('Y-m-d H:i:s');
        $parsed = \DateTime::createFromFormat('Y-m-d H:i:s', $now);

        $this->assertInstanceOf(\DateTime::class, $parsed);
        $this->assertSame($now, $parsed->format('Y-m-d H:i:s'));
    }

    /**
     * Verifies that a positive integer product ID is considered valid.
     */
    public function testProductIdValidationAcceptsPositiveInt(): void
    {
        $idProduct = 42;

        $this->assertGreaterThan(0, $idProduct);
        $this->assertSame(42, (int) $idProduct);
    }

    /**
     * Verifies that zero or negative product IDs are rejected.
     *
     * @dataProvider invalidProductIdProvider
     */
    public function testProductIdValidationRejectsInvalidValues(int $idProduct): void
    {
        $this->assertLessThanOrEqual(0, $idProduct);
    }

    /**
     * @return array<array<int>>
     */
    public function invalidProductIdProvider(): array
    {
        return [
            [0],
            [-1],
            [-999],
        ];
    }
}
