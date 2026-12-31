<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Magento\Framework\Exception\LocalizedException;

/**
 * Converts the IDs of store views, which differ between shops, to their codes and back.
 */
class StoreCodes
{
    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     */
    public function __construct(protected Stores $storeHelper, protected Variables $variables)
    {
    }

    /**
     * Returns the codes, "admin" for all store views.
     *
     * @param array $storeIds
     *
     * @phpstan-param array<int|string, mixed> $storeIds
     *
     * @return string[]
     */
    public function getCodes(array $storeIds): array
    {
        $storeIds = array_map($this->variables->intValue(...), $storeIds);

        return array_values(array_map('strval', array_keys(array_intersect($this->getStoreIds(), $storeIds))));
    }

    /**
     * Returns the IDs in this shop.
     *
     * @param mixed $codes
     * @param Options $options
     *
     * @return int[]
     * @throws LocalizedException if a store view does not exist
     */
    public function getIds(mixed $codes, Options $options): array
    {
        $allStoreIds = $this->getStoreIds();

        $storeIds = [];

        foreach (is_array($codes) ? $codes : [] as $code) {
            $code = $this->variables->stringValueOrDefault($code);
            $code = $options->storeMap[ $code ] ?? $code;

            if (! array_key_exists($code, $allStoreIds)) {
                throw new LocalizedException(__('There is no store view with the code: %1', $code));
            }

            $storeIds[] = $allStoreIds[ $code ];
        }

        if ($storeIds === []) {
            throw new LocalizedException(__('The entry has no store view.'));
        }

        return array_values(array_unique($storeIds));
    }

    /**
     * Reads pairs of codes like "german=de", separated by commas or line breaks.
     *
     * @param string $text
     *
     * @return array<string, string>
     * @throws LocalizedException if a pair is incomplete
     */
    public function parseMap(string $text): array
    {
        $map = [];

        foreach (preg_split('/[\s,]+/', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $pair) {
            $codes = explode('=', $pair);

            if (count($codes) !== 2 || $codes[ 0 ] === '' || $codes[ 1 ] === '') {
                throw new LocalizedException(__('Invalid assignment of store views: %1', $pair));
            }

            $map[ $codes[ 0 ] ] = $codes[ 1 ];
        }

        return $map;
    }

    /**
     * Returns the IDs of all store views by code.
     *
     * @return array<string, int>
     */
    private function getStoreIds(): array
    {
        $storeIds = [];

        foreach ($this->storeHelper->getStores(true) as $store) {
            $storeIds[ $this->variables->stringValueOrDefault($store->getCode()) ] =
                $this->variables->intValue($store->getId());
        }

        return $storeIds;
    }
}
