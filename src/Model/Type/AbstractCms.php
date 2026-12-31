<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model\Type;

use FeWeDev\Base\Variables;
use Infrangible\ShopTransfer\Model\BlockIds;
use Infrangible\ShopTransfer\Model\Options;
use Infrangible\ShopTransfer\Model\StoreCodes;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

/**
 * Base of CMS blocks and pages, which exist once per identifier and store views.
 */
abstract class AbstractCms extends AbstractType
{
    /**
     * @param Variables $variables
     * @param StoreCodes $storeCodes
     * @param BlockIds $blockIds
     */
    public function __construct(
        Variables $variables,
        protected StoreCodes $storeCodes,
        protected BlockIds $blockIds
    ) {
        parent::__construct($variables);
    }

    /**
     * Returns the values with the codes of the store views.
     *
     * @param AbstractModel $model
     *
     * @return array<string, mixed>
     */
    protected function exportModel(AbstractModel $model): array
    {
        $entry = parent::exportModel($model);

        $entry[ 'content' ] = $this->blockIds->replaceInContent(
            $this->variables->stringValueOrDefault($entry[ 'content' ] ?? null)
        );
        $entry[ 'stores' ] = $this->storeCodes->getCodes($this->getStoreIds($model));

        return $entry;
    }

    /**
     * Converts the codes of the store views.
     *
     * @param array $entry
     * @param Options $options
     *
     * @phpstan-param array<string, mixed> $entry
     *
     * @return array<string, mixed>
     * @throws LocalizedException if a store view does not exist
     */
    protected function convertEntry(array $entry, Options $options): array
    {
        $values = parent::convertEntry($entry, $options);

        $values[ 'stores' ] = $this->storeCodes->getIds($entry[ 'stores' ] ?? null, $options);
        $values[ 'store_id' ] = $values[ 'stores' ];

        return $values;
    }

    /**
     * Compares the store views, because every store view can have its own entry with the same identifier.
     *
     * @param AbstractModel $model
     * @param array $values
     *
     * @phpstan-param array<string, mixed> $values
     *
     * @return bool
     */
    protected function isSame(AbstractModel $model, array $values): bool
    {
        $storeIds = is_array($values[ 'stores' ]) ? $values[ 'stores' ] : [];
        $modelStoreIds = $this->getStoreIds($model);

        return array_diff($storeIds, $modelStoreIds) === [] && array_diff($modelStoreIds, $storeIds) === [];
    }

    /**
     * Returns the field with the name.
     *
     * @return string
     */
    protected function getNameField(): string
    {
        return 'identifier';
    }

    /**
     * Returns the fields that are not transferred.
     *
     * @return string[]
     */
    protected function getIgnoredFields(): array
    {
        return [
            'block_id',
            'page_id',
            'row_id',
            'created_in',
            'updated_in',
            'creation_time',
            'update_time',
            'store_id',
            'store_code',
            'stores',
            '_first_store_id'
        ];
    }

    /**
     * Returns the IDs of the store views, which the collection loads.
     *
     * @param AbstractModel $model
     *
     * @return int[]
     */
    private function getStoreIds(AbstractModel $model): array
    {
        return array_map($this->variables->intValue(...), array_values((array)$model->getData('store_id')));
    }
}
