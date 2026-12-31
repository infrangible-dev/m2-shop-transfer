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
use Magento\Framework\Model\AbstractModel;

/**
 * Base of email and newsletter templates.
 */
abstract class AbstractTemplate extends AbstractType
{
    /**
     * @param Variables $variables
     * @param BlockIds $blockIds
     */
    public function __construct(Variables $variables, protected BlockIds $blockIds)
    {
        parent::__construct($variables);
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
}
