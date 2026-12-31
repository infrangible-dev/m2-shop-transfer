<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Model;

use Exception;
use Magento\Framework\Exception\LocalizedException;

/**
 * Reads contents from JSON.
 */
class Importer
{
    /**
     * @param TypePool $typePool
     * @param ResultFactory $resultFactory
     */
    public function __construct(protected TypePool $typePool, protected ResultFactory $resultFactory)
    {
    }

    /**
     * Saves the contents. An entry that fails does not stop the other ones.
     *
     * @param string $json
     * @param array|null $codes null for all types of the file
     * @param Options $options
     *
     * @phpstan-param array<int|string, string>|null $codes
     *
     * @return Result[]
     * @throws LocalizedException if the file is not valid
     */
    public function import(string $json, ?array $codes, Options $options): array
    {
        $data = $this->decode($json);

        $results = [];

        foreach ($this->typePool->getTypes($codes) as $code => $type) {
            $entries = $data[ $code ] ?? null;

            foreach (is_array($entries) ? $entries : [] as $entry) {
                if (! is_array($entry)) {
                    continue;
                }

                $name = $type->getName($entry);

                try {
                    $status = $type->import($entry, $options);
                    $message = '';
                } catch (Exception $exception) {
                    $status = Result::FAILED;
                    $message = $exception->getMessage();
                }

                $results[] = $this->resultFactory->create(
                    ['type' => $code, 'name' => $name, 'status' => $status, 'message' => $message]
                );
            }
        }

        return $results;
    }

    /**
     * Reads the entries by type.
     *
     * @param string $json
     *
     * @return array<int|string, mixed>
     * @throws LocalizedException if the file is not valid
     */
    private function decode(string $json): array
    {
        $content = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new LocalizedException(__('The file is not valid: %1', json_last_error_msg()));
        }

        if (! is_array($content) || ($content[ 'format' ] ?? null) !== Exporter::FORMAT ||
            ! is_array($content[ 'data' ] ?? null)) {
            throw new LocalizedException(__('The file is no export of this module.'));
        }

        if (($content[ 'version' ] ?? null) !== Exporter::VERSION) {
            throw new LocalizedException(__('The file was exported with another version of this module.'));
        }

        return $content[ 'data' ];
    }
}
