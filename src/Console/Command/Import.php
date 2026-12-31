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
 * The command shop:transfer:import.
 */
class Import extends Command
{
    /**
     * Returns the name of the command.
     *
     * @return string
     */
    protected function getCommandName(): string
    {
        return 'shop:transfer:import';
    }

    /**
     * Returns the description of the command.
     *
     * @return string
     */
    protected function getCommandDescription(): string
    {
        return 'Import CMS contents, widgets and templates from a JSON file';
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
            new InputOption('file', null, InputOption::VALUE_REQUIRED, 'The file to read'),
            new InputOption('types', null, InputOption::VALUE_OPTIONAL, 'Codes of the contents, separated by commas'),
            new InputOption('overwrite', null, InputOption::VALUE_NONE, 'Replace existing entries'),
            new InputOption('test', null, InputOption::VALUE_NONE, 'Only show what would be changed'),
            new InputOption('stores', null, InputOption::VALUE_OPTIONAL, 'Other store views, for example german=de')
        ];
    }

    /**
     * Returns the class of the script that the command runs.
     *
     * @return string
     */
    protected function getClassName(): string
    {
        return Script\Import::class;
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
