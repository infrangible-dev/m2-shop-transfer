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
use Infrangible\ShopTransfer\Model\Options;
use Infrangible\ShopTransfer\Model\Result;
use LogicException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Base of the types with one model per entry.
 */
abstract class AbstractType implements TypeInterface
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Returns all entries of this shop, without its IDs.
     *
     * @return array
     * @phpstan-return array<int, array<string, mixed>>
     */
    public function export(): array
    {
        return array_values(array_map($this->exportModel(...), $this->getModels(null)));
    }

    /**
     * Returns the name of an entry for the messages.
     *
     * @param array $entry
     *
     * @phpstan-param array<string, mixed> $entry
     *
     * @return string
     */
    public function getName(array $entry): string
    {
        return $this->variables->stringValueOrDefault($entry[ $this->getNameField() ] ?? null);
    }

    /**
     * Saves an entry.
     *
     * @param array $entry
     * @param Options $options
     *
     * @phpstan-param array<string, mixed> $entry
     *
     * @return string status of the Result
     * @throws Exception if the entry cannot be saved
     */
    public function import(array $entry, Options $options): string
    {
        // also in test mode, to find missing store views and themes
        $values = $this->convertEntry($entry, $options);

        $existingModel = null;

        foreach ($this->getModels($this->getName($entry)) as $model) {
            if ($this->isSame($model, $values)) {
                $existingModel = $model;

                break;
            }
        }

        if ($existingModel !== null && ! $options->isOverwriting) {
            return Result::SKIPPED;
        }

        if (! $options->isTest) {
            $this->saveModel($existingModel, $values);
        }

        return $existingModel === null ? Result::CREATED : Result::UPDATED;
    }

    /**
     * Returns the values of a model without the ones that only fit to this shop.
     *
     * @param AbstractModel $model
     *
     * @return array<string, mixed>
     */
    protected function exportModel(AbstractModel $model): array
    {
        $entry = [];

        $values = $model->getData();

        foreach (is_array($values) ? $values : [] as $key => $value) {
            if (($value === null || is_scalar($value)) && ! in_array($key, $this->getIgnoredFields(), true)) {
                $entry[ (string)$key ] = $value;
            }
        }

        return $entry;
    }

    /**
     * Converts an entry of the file to the values of the model.
     *
     * @param array $entry
     * @param Options $options
     *
     * @phpstan-param array<string, mixed> $entry
     *
     * @return array<string, mixed>
     * @throws LocalizedException if the entry has no name, or a store view or a theme does not exist
     */
    protected function convertEntry(array $entry, Options $options): array
    {
        if ($this->getName($entry) === '') {
            throw new LocalizedException(__('The entry has no name.'));
        }

        return array_diff_key($entry, array_flip($this->getIgnoredFields()));
    }

    /**
     * Tells whether a model with the same name is the one of the values.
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
        return true;
    }

    /**
     * Returns the field with the name.
     *
     * @return string
     */
    abstract protected function getNameField(): string;

    /**
     * Returns the fields that are not transferred, for example IDs and dates.
     *
     * @return string[]
     */
    abstract protected function getIgnoredFields(): array;

    /**
     * Returns the models.
     *
     * @param string|null $name null for all
     *
     * @return AbstractModel[]
     */
    protected function getModels(?string $name): array
    {
        $collection = $this->createCollection();

        if ($name !== null) {
            $collection->addFieldToFilter($this->getNameField(), ['eq' => $name]);
        }

        return array_filter($collection->getItems(), static fn (mixed $model): bool => $model instanceof AbstractModel);
    }

    /**
     * Saves the values in a model.
     *
     * @param AbstractModel|null $model null for a new one
     * @param array $values
     *
     * @phpstan-param array<string, mixed> $values
     *
     * @return void
     * @throws Exception
     */
    private function saveModel(?AbstractModel $model, array $values): void
    {
        $collection = $this->createCollection();

        $model = $model ?? $collection->getNewEmptyItem();

        if (! $model instanceof AbstractModel) {
            throw new LogicException('The collection has no models');
        }

        $model->addData($values);

        $resource = $collection->getResource();

        $resource->save($model);
    }

    /**
     * Creates the collection of all entries.
     *
     * @return AbstractCollection
     */
    abstract protected function createCollection(): AbstractCollection;
}
