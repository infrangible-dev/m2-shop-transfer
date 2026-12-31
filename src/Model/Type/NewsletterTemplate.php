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
use Magento\Newsletter\Model\ResourceModel\Template\CollectionFactory;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Magento\Framework\Phrase;

/**
 * Newsletter templates.
 */
class NewsletterTemplate extends AbstractTemplate
{
    /**
     * @param Variables $variables
     * @param BlockIds $blockIds
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        Variables $variables,
        BlockIds $blockIds,
        protected CollectionFactory $collectionFactory
    ) {
        parent::__construct($variables, $blockIds);
    }

    /**
     * Returns the label.
     *
     * @return Phrase
     */
    public function getLabel(): Phrase
    {
        return __('Newsletter Templates');
    }

    /**
     * Creates the collection of all entries.
     *
     * @return AbstractCollection
     */
    protected function createCollection(): AbstractCollection
    {
        $collection = $this->collectionFactory->create();

        // the other ones are former versions of sent newsletters
        $collection->addFieldToFilter('template_actual', ['eq' => 1]);

        return $collection;
    }
}
