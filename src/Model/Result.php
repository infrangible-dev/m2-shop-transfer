<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model;

/**
 * The result of an entry of an import.
 */
class Result
{
    public const CREATED = 'created';

    public const UPDATED = 'updated';

    public const SKIPPED = 'skipped';

    public const FAILED = 'failed';

    /**
     * @param string $type
     * @param string $name
     * @param string $status one of the constants
     * @param string $message reason of a failure
     */
    public function __construct(
        public readonly string $type,
        public readonly string $name,
        public readonly string $status,
        public readonly string $message = ''
    ) {
    }
}
