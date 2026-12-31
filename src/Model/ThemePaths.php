<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model;

use FeWeDev\Base\Variables;
use Magento\Framework\Exception\LocalizedException;
use Magento\Theme\Model\ResourceModel\Theme\CollectionFactory;

/**
 * Converts the IDs of themes, which differ between shops, to their paths and back.
 */
class ThemePaths
{
    /** @var array<int, string>|null */
    private ?array $paths = null;

    /**
     * @param CollectionFactory $collectionFactory
     * @param Variables $variables
     */
    public function __construct(protected CollectionFactory $collectionFactory, protected Variables $variables)
    {
    }

    /**
     * Returns the path, for example "frontend/Magento/luma".
     *
     * @param mixed $themeId
     *
     * @return string an empty string without theme
     */
    public function getPath(mixed $themeId): string
    {
        return is_numeric($themeId) ? $this->getPaths()[ (int)$themeId ] ?? '' : '';
    }

    /**
     * Returns the ID in this shop.
     *
     * @param mixed $path
     *
     * @return int|null null without theme
     * @throws LocalizedException if the theme does not exist
     */
    public function getId(mixed $path): ?int
    {
        $path = $this->variables->stringValueOrDefault($path);

        if ($path === '') {
            return null;
        }

        $themeId = array_search($path, $this->getPaths(), true);

        if ($themeId === false) {
            throw new LocalizedException(__('There is no theme with the path: %1', $path));
        }

        return $themeId;
    }

    /**
     * Returns the paths of all themes by ID.
     *
     * @return array<int, string>
     */
    private function getPaths(): array
    {
        if ($this->paths === null) {
            $this->paths = [];

            foreach ($this->collectionFactory->create()->getItems() as $theme) {
                $this->paths[ $this->variables->intValue($theme->getData('theme_id')) ] = sprintf(
                    '%s/%s',
                    $this->variables->stringValueOrDefault($theme->getData('area')),
                    $this->variables->stringValueOrDefault($theme->getData('theme_path'))
                );
            }
        }

        return $this->paths;
    }
}
