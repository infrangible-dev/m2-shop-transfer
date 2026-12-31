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
use Infrangible\ShopTransfer\Model\Options;
use Infrangible\ShopTransfer\Model\StoreCodes;
use Infrangible\ShopTransfer\Model\ThemePaths;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Phrase;
use Magento\Widget\Model\ResourceModel\Widget\Instance as InstanceResource;
use Magento\Widget\Model\ResourceModel\Widget\Instance\CollectionFactory;
use Magento\Widget\Model\Widget\Instance;
use Magento\Widget\Model\Widget\InstanceFactory;

/**
 * Widgets with their places in the layout.
 */
class Widget extends AbstractType
{
    /**
     * @param Variables $variables
     * @param StoreCodes $storeCodes
     * @param ThemePaths $themePaths
     * @param BlockIds $blockIds
     * @param InstanceFactory $modelFactory
     * @param InstanceResource $modelResource
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        Variables $variables,
        protected StoreCodes $storeCodes,
        protected ThemePaths $themePaths,
        protected BlockIds $blockIds,
        protected InstanceFactory $modelFactory,
        protected InstanceResource $modelResource,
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
        return __('Widgets');
    }

    /**
     * Returns the values with the store views, the theme, the parameters and the places.
     *
     * @param AbstractModel $model
     *
     * @return array<string, mixed>
     */
    protected function exportModel(AbstractModel $model): array
    {
        $entry = parent::exportModel($model);

        if (! $model instanceof Instance) {
            return $entry;
        }

        $parameters = $model->getWidgetParameters();

        if (isset($parameters[ 'block_id' ])) {
            $parameters[ 'block_id' ] = $this->blockIds->replace(
                $this->variables->stringValueOrDefault($parameters[ 'block_id' ])
            );
        }

        $entry[ 'widget_parameters' ] = $parameters;
        $entry[ 'stores' ] = $this->storeCodes->getCodes((array)$model->getStoreIds());
        $entry[ 'theme' ] = $this->themePaths->getPath($model->getData('theme_id'));
        $entry[ 'places' ] = [];

        $pageGroups = $model->getData('page_groups');

        foreach (is_array($pageGroups) ? $pageGroups : [] as $pageGroup) {
            if (is_array($pageGroup)) {
                $entry[ 'places' ][] = array_diff_key($pageGroup, ['page_id' => true, 'instance_id' => true]);
            }
        }

        return $entry;
    }

    /**
     * Converts the store views, the theme and the places. The places have the format of the form in the admin area.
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

        $values[ 'store_ids' ] = $this->storeCodes->getIds($entry[ 'stores' ] ?? null, $options);
        $values[ 'theme_id' ] = $this->themePaths->getId($entry[ 'theme' ] ?? null);
        $values[ 'widget_parameters' ] = $entry[ 'widget_parameters' ] ?? [];
        $values[ 'page_groups' ] = [];

        $places = $entry[ 'places' ] ?? null;

        foreach (is_array($places) ? $places : [] as $place) {
            if (! is_array($place)) {
                continue;
            }

            $group = $this->variables->stringValueOrDefault($place[ 'page_group' ] ?? null);

            $values[ 'page_groups' ][] = [
                'page_group' => $group,
                $group       => [
                    'page_id'       => 0,
                    'layout_handle' => $place[ 'layout_handle' ] ?? '',
                    'for'           => $place[ 'page_for' ] ?? 'all',
                    'block'         => $place[ 'block_reference' ] ?? '',
                    'template'      => $place[ 'page_template' ] ?? '',
                    'entities'      => $place[ 'entities' ] ?? ''
                ]
            ];
        }

        return $values;
    }

    /**
     * Compares the kind and the theme, because several widgets can have the same title.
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
        return $model->getData('instance_type') === ($values[ 'instance_type' ] ?? null) &&
            $this->variables->intValue($model->getData('theme_id') ?? 0) ===
            $this->variables->intValue($values[ 'theme_id' ] ?? 0);
    }

    /**
     * Returns the field with the name.
     *
     * @return string
     */
    protected function getNameField(): string
    {
        return 'title';
    }

    /**
     * Returns the fields that are not transferred, or converted.
     *
     * @return string[]
     */
    protected function getIgnoredFields(): array
    {
        return [
            'instance_id',
            'theme_id',
            'store_ids',
            'widget_parameters',
            'page_groups',
            'stores',
            'theme',
            'places'
        ];
    }

    /**
     * Returns the widgets with their places, which the collection does not load.
     *
     * @param string|null $name null for all
     *
     * @return AbstractModel[]
     */
    protected function getModels(?string $name): array
    {
        $collection = $this->collectionFactory->create();

        if ($name !== null) {
            $collection->addFieldToFilter('title', ['eq' => $name]);
        }

        $models = [];

        foreach ($collection->getAllIds() as $instanceId) {
            $model = $this->modelFactory->create();

            $this->modelResource->load($model, $instanceId);

            $models[] = $model;
        }

        return $models;
    }

    /**
     * Creates an empty widget.
     *
     * @return AbstractModel
     */
    protected function createModel(): AbstractModel
    {
        return $this->modelFactory->create();
    }

    /**
     * Saves a widget.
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
