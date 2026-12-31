<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model;

use Exception;
use Infrangible\ShopTransfer\Model\Type\TypeInterface;

/**
 * Writes contents to JSON.
 */
class Exporter
{
    public const FORMAT = 'infrangible-shop-transfer';

    public const VERSION = 1;

    /**
     * @param TypePool $typePool
     */
    public function __construct(protected TypePool $typePool)
    {
    }

    /**
     * Returns the contents of the types.
     *
     * @param array|null $codes null for all types
     *
     * @phpstan-param array<int|string, string>|null $codes
     *
     * @return string
     * @throws Exception
     */
    public function export(?array $codes): string
    {
        $data = array_map(
            static fn (TypeInterface $type): array => $type->export(),
            $this->typePool->getTypes($codes)
        );

        return json_encode(
            ['format' => self::FORMAT, 'version' => self::VERSION, 'data' => $data],
            JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
    }
}
