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
use Infrangible\ShopTransfer\Model\StoreCodes;
use Magento\Cms\Model\ResourceModel\Block\CollectionFactory;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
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
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        Variables $variables,
        StoreCodes $storeCodes,
        BlockIds $blockIds,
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
     * Creates the collection of all entries.
     *
     * @return AbstractCollection
     */
    protected function createCollection(): AbstractCollection
    {
        return $this->collectionFactory->create();
    }
}
