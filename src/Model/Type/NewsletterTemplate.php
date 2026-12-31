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
use Magento\Newsletter\Model\ResourceModel\Template as TemplateResource;
use Magento\Newsletter\Model\ResourceModel\Template\CollectionFactory;
use Magento\Newsletter\Model\TemplateFactory;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Phrase;

/**
 * Newsletter templates.
 */
class NewsletterTemplate extends AbstractType
{
    /**
     * @param Variables $variables
     * @param BlockIds $blockIds
     * @param TemplateFactory $modelFactory
     * @param TemplateResource $modelResource
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        Variables $variables,
        protected BlockIds $blockIds,
        protected TemplateFactory $modelFactory,
        protected TemplateResource $modelResource,
        protected CollectionFactory $collectionFactory
    ) {
        parent::__construct($variables);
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
     * Returns the values, with the identifiers of the used CMS blocks.
     *
     * @param AbstractModel $model
     *
     * @return array<string, mixed>
     */
    protected function exportModel(AbstractModel $model): array
    {
        $entry = parent::exportModel($model);

        $entry[ 'template_text' ] = $this->blockIds->replaceInContent(
            $this->variables->stringValueOrDefault($entry[ 'template_text' ] ?? null)
        );

        return $entry;
    }

    /**
     * Returns the field with the name.
     *
     * @return string
     */
    protected function getNameField(): string
    {
        return 'template_code';
    }

    /**
     * Returns the fields that are not transferred.
     *
     * @return string[]
     */
    protected function getIgnoredFields(): array
    {
        return ['template_id', 'added_at', 'modified_at'];
    }

    /**
     * Returns the templates.
     *
     * @param string|null $name null for all
     *
     * @return AbstractModel[]
     */
    protected function getModels(?string $name): array
    {
        $collection = $this->collectionFactory->create();

        // the other ones are former versions of sent newsletters
        $collection->addFieldToFilter('template_actual', ['eq' => 1]);

        if ($name !== null) {
            $collection->addFieldToFilter('template_code', ['eq' => $name]);
        }

        return array_filter($collection->getItems(), static fn (mixed $model): bool => $model instanceof AbstractModel);
    }

    /**
     * Creates an empty template.
     *
     * @return AbstractModel
     */
    protected function createModel(): AbstractModel
    {
        return $this->modelFactory->create();
    }

    /**
     * Saves a template.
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
