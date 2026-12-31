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
use Infrangible\ShopTransfer\Model\ThemePaths;
use Magento\Cms\Model\ResourceModel\Page\CollectionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Magento\Framework\Phrase;

/**
 * CMS pages.
 */
class CmsPage extends AbstractCms
{
    /**
     * @param Variables $variables
     * @param StoreCodes $storeCodes
     * @param BlockIds $blockIds
     * @param CollectionFactory $collectionFactory
     * @param ThemePaths $themePaths
     */
    public function __construct(
        Variables $variables,
        StoreCodes $storeCodes,
        BlockIds $blockIds,
        protected CollectionFactory $collectionFactory,
        protected ThemePaths $themePaths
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
        return __('CMS Pages');
    }

    /**
     * Returns the values with the path of the custom theme.
     *
     * @param AbstractModel $model
     *
     * @return array<string, mixed>
     */
    protected function exportModel(AbstractModel $model): array
    {
        $entry = parent::exportModel($model);

        $entry[ 'custom_theme' ] = $this->themePaths->getPath($entry[ 'custom_theme' ] ?? null);

        return $entry;
    }

    /**
     * Converts the path of the custom theme.
     *
     * @param array $entry
     * @param Options $options
     *
     * @phpstan-param array<string, mixed> $entry
     *
     * @return array<string, mixed>
     * @throws LocalizedException if a store view or the theme does not exist
     */
    protected function convertEntry(array $entry, Options $options): array
    {
        $values = parent::convertEntry($entry, $options);

        $values[ 'custom_theme' ] = $this->themePaths->getId($entry[ 'custom_theme' ] ?? null);

        return $values;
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
