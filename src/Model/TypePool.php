<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model;

use Infrangible\ShopTransfer\Model\Type\TypeInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * The kinds of content that can be transferred, in the order of the import.
 */
class TypePool
{
    /**
     * @param array $types
     *
     * @phpstan-param array<string, TypeInterface> $types
     */
    public function __construct(protected array $types = [])
    {
    }

    /**
     * Returns all types by code.
     *
     * @return array<string, TypeInterface>
     */
    public function getAllTypes(): array
    {
        return $this->types;
    }

    /**
     * Returns the types with the codes, by code.
     *
     * @param array|null $codes null for all
     *
     * @phpstan-param array<int|string, string>|null $codes
     *
     * @return array<string, TypeInterface>
     * @throws LocalizedException if a type does not exist
     */
    public function getTypes(?array $codes): array
    {
        if ($codes === null) {
            return $this->types;
        }

        foreach ($codes as $code) {
            if (! array_key_exists($code, $this->types)) {
                throw new LocalizedException(__('Unknown content: %1', $code));
            }
        }

        return array_intersect_key($this->types, array_flip($codes));
    }
}
