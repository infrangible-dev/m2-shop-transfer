<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model\Type;

use Exception;
use Infrangible\ShopTransfer\Model\Options;
use Magento\Framework\Phrase;

/**
 * A kind of content that can be transferred. Other modules can add their own ones to the TypePool.
 */
interface TypeInterface
{
    /**
     * Returns the label.
     *
     * @return Phrase
     */
    public function getLabel(): Phrase;

    /**
     * Returns all entries of this shop, without its IDs.
     *
     * @return array
     * @phpstan-return array<int, array<string, mixed>>
     * @throws Exception
     */
    public function export(): array;

    /**
     * Returns the name of an entry for the messages.
     *
     * @param array $entry
     *
     * @phpstan-param array<string, mixed> $entry
     *
     * @return string
     */
    public function getName(array $entry): string;

    /**
     * Saves an entry.
     *
     * @param array $entry
     * @param Options $options
     *
     * @phpstan-param array<string, mixed> $entry
     *
     * @return string status of the Result
     * @throws Exception if the entry cannot be saved
     */
    public function import(array $entry, Options $options): string;
}
