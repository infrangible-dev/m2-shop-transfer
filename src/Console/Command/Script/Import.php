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
use Infrangible\ShopTransfer\Model\Importer;
use Infrangible\ShopTransfer\Model\OptionsFactory;
use Infrangible\ShopTransfer\Model\Result;
use Infrangible\ShopTransfer\Model\StoreCodes;
use InvalidArgumentException;
use Magento\Framework\Filesystem\Driver\File;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Script of the command shop:transfer:import.
 */
class Import extends Script
{
    /**
     * @param Importer $importer
     * @param OptionsFactory $optionsFactory
     * @param StoreCodes $storeCodes
     * @param File $file
     * @param Variables $variables
     */
    public function __construct(
        protected Importer $importer,
        protected OptionsFactory $optionsFactory,
        protected StoreCodes $storeCodes,
        protected File $file,
        protected Variables $variables
    ) {
    }

    /**
     * Reads the file and shows the result of every entry.
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     *
     * @return int 1 if an entry failed
     * @throws Exception
     */
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $fileName = $this->getOption($input, 'file');

        if ($fileName === '') {
            throw new InvalidArgumentException('Please specify the option --file');
        }

        $types = $this->getOption($input, 'types');

        $results = $this->importer->import(
            $this->file->fileGetContents($fileName),
            $types === '' ? null : array_map(trim(...), explode(',', $types)),
            $this->optionsFactory->create(
                [
                    'isOverwriting' => (bool)$input->getOption('overwrite'),
                    'isTest'        => (bool)$input->getOption('test'),
                    'storeMap'      => $this->storeCodes->parseMap($this->getOption($input, 'stores'))
                ]
            )
        );

        $exitCode = 0;

        foreach ($results as $result) {
            $output->writeln(
                rtrim(sprintf('%s: %s: %s %s', $result->status, $result->type, $result->name, $result->message))
            );

            $exitCode = $result->status === Result::FAILED ? 1 : $exitCode;
        }

        return $exitCode;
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
