<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model;

use FeWeDev\Base\Variables;
use Magento\Cms\Model\ResourceModel\Block\CollectionFactory;

/**
 * Replaces the IDs of CMS blocks, which differ between shops, with their identifiers. Magento accepts both.
 */
class BlockIds
{
    /** @var array<int, string>|null */
    private ?array $identifiers = null;

    /**
     * @param CollectionFactory $collectionFactory
     * @param Variables $variables
     */
    public function __construct(protected CollectionFactory $collectionFactory, protected Variables $variables)
    {
    }

    /**
     * Replaces the IDs in the directives of a content.
     *
     * @param string $content
     *
     * @return string
     */
    public function replaceInContent(string $content): string
    {
        return preg_replace_callback(
            '/({{(?:widget|block)\s[^}]*?\bblock_id=["\'])(\d+)(?=["\'])/',
            fn (array $matches): string => $matches[ 1 ] . $this->replace($matches[ 2 ]),
            $content
        ) ?? $content;
    }

    /**
     * Replaces an ID.
     *
     * @param string $blockId
     *
     * @return string the same value if there is no block with this ID
     */
    public function replace(string $blockId): string
    {
        if (! is_numeric($blockId)) {
            return $blockId;
        }

        if ($this->identifiers === null) {
            $this->identifiers = [];

            foreach ($this->collectionFactory->create()->getItems() as $block) {
                $this->identifiers[ $this->variables->intValue($block->getData('block_id')) ] =
                    $this->variables->stringValueOrDefault($block->getData('identifier'));
            }
        }

        return $this->identifiers[ (int)$blockId ] ?? $blockId;
    }
}
