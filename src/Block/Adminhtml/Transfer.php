<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Block\Adminhtml;

use Infrangible\ShopTransfer\Model\Type\TypeInterface;
use Infrangible\ShopTransfer\Model\TypePool;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;

/**
 * The forms for the export and the import.
 */
class Transfer extends Template
{
    /**
     * @param Context $context
     * @param TypePool $typePool
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(Context $context, protected TypePool $typePool, array $data = [])
    {
        parent::__construct($context, $data);
    }

    /**
     * Returns the labels of the contents by code.
     *
     * @return array<string, string>
     */
    public function getTypeLabels(): array
    {
        return array_map(
            static fn (TypeInterface $type): string => $type->getLabel()->render(),
            $this->typePool->getAllTypes()
        );
    }
}
