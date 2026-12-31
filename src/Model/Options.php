<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model;

/**
 * The options of an import.
 */
class Options
{
    /**
     * @param bool $isOverwriting true to replace existing entries, false to keep them
     * @param bool $isTest true to save nothing
     * @param array $storeMap codes of the store views of the file, and the ones of this shop
     *
     * @phpstan-param array<string, string> $storeMap
     */
    public function __construct(
        public readonly bool $isOverwriting = false,
        public readonly bool $isTest = false,
        public readonly array $storeMap = []
    ) {
    }
}
