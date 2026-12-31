<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Console\Command;

use Infrangible\Core\Console\Command\Command;
use Magento\Framework\App\Area;
use Symfony\Component\Console\Input\InputOption;

/**
 * The command shop:transfer:export.
 */
class Export extends Command
{
    /**
     * Returns the name of the command.
     *
     * @return string
     */
    protected function getCommandName(): string
    {
        return 'shop:transfer:export';
    }

    /**
     * Returns the description of the command.
     *
     * @return string
     */
    protected function getCommandDescription(): string
    {
        return 'Export CMS contents, widgets and templates to a JSON file';
    }

    /**
     * Returns the options of the command.
     *
     * @return array
     * @phpstan-return array<InputOption>
     */
    protected function getCommandDefinition(): array
    {
        return [
            new InputOption('file', null, InputOption::VALUE_REQUIRED, 'The file to write'),
            new InputOption('types', null, InputOption::VALUE_REQUIRED, 'Codes of the contents, separated by commas')
        ];
    }

    /**
     * Returns the class of the script that the command runs.
     *
     * @return string
     */
    protected function getClassName(): string
    {
        return Script\Export::class;
    }

    /**
     * Returns the area of the script.
     *
     * @return string
     */
    protected function getArea(): string
    {
        return Area::AREA_ADMINHTML;
    }
}
