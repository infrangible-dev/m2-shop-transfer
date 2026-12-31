<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Console\Command\Script;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\Core\Console\Command\Script;
use Infrangible\ShopTransfer\Model\Exporter;
use InvalidArgumentException;
use Magento\Framework\Filesystem\Driver\File;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Script of the command shop:transfer:export.
 */
class Export extends Script
{
    /**
     * @param Exporter $exporter
     * @param File $file
     * @param Variables $variables
     */
    public function __construct(protected Exporter $exporter, protected File $file, protected Variables $variables)
    {
    }

    /**
     * Writes the file.
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     *
     * @return int
     * @throws Exception
     */
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $fileName = $this->getOption($input, 'file');

        if ($fileName === '') {
            throw new InvalidArgumentException('Please specify the option --file');
        }

        $types = $this->getOption($input, 'types');

        $this->file->filePutContents(
            $fileName,
            $this->exporter->export($types === '' ? null : array_map(trim(...), explode(',', $types)))
        );

        $output->writeln(sprintf('Exported to: %s', $fileName));

        return 0;
    }

    /**
     * Returns the value of an option.
     *
     * @param InputInterface $input
     * @param string $name
     *
     * @return string
     */
    private function getOption(InputInterface $input, string $name): string
    {
        return $this->variables->stringValueOrDefault($input->getOption($name));
    }
}
