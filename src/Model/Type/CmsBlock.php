<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model\Type;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\ShopTransfer\Model\BlockIds;
use Infrangible\ShopTransfer\Model\StoreCodes;
use Magento\Cms\Model\BlockFactory;
use Magento\Cms\Model\ResourceModel\Block as BlockResource;
use Magento\Cms\Model\ResourceModel\Block\CollectionFactory;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Phrase;

/**
 * CMS blocks.
 */
class CmsBlock extends AbstractCms
{
    /**
     * @param Variables $variables
     * @param StoreCodes $storeCodes
     * @param BlockIds $blockIds
     * @param BlockFactory $modelFactory
     * @param BlockResource $modelResource
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        Variables $variables,
        StoreCodes $storeCodes,
        BlockIds $blockIds,
        protected BlockFactory $modelFactory,
        protected BlockResource $modelResource,
        protected CollectionFactory $collectionFactory
    ) {
        parent::__construct($variables, $storeCodes, $blockIds);
    }

    /**
     * Returns the label.
     *
     * @return Phrase
     */
    public function getLabel(): Phrase
    {
        return __('CMS Blocks');
    }

    /**
     * Returns the IDs of the store views.
     *
     * @param AbstractModel $model
     *
     * @return int[]
     */
    protected function getStoreIds(AbstractModel $model): array
    {
        return array_map(
            $this->variables->intValue(...),
            array_values($this->modelResource->lookupStoreIds($this->variables->intValue($model->getId())))
        );
    }

    /**
     * Returns the blocks.
     *
     * @param string|null $name null for all
     *
     * @return AbstractModel[]
     */
    protected function getModels(?string $name): array
    {
        $collection = $this->collectionFactory->create();

        if ($name !== null) {
            $collection->addFieldToFilter('identifier', ['eq' => $name]);
        }

        return array_filter($collection->getItems(), static fn (mixed $model): bool => $model instanceof AbstractModel);
    }

    /**
     * Creates an empty block.
     *
     * @return AbstractModel
     */
    protected function createModel(): AbstractModel
    {
        return $this->modelFactory->create();
    }

    /**
     * Saves a block.
     *
     * @param AbstractModel $model
     *
     * @return void
     * @throws Exception
     */
    protected function saveModel(AbstractModel $model): void
    {
        $this->modelResource->save($model);
    }
}
