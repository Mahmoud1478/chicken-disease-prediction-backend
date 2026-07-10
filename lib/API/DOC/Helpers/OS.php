<?php

declare(strict_types=1);

namespace Lib\API\DOC\Helpers;

use RuntimeException;

class OS
{
    /**
     * Recursively copy files from source to destination
     *
     * @throws RuntimeException
     */
    public static function copy(string $source, string $destination): void
    {
        if (! is_dir($destination) && ! mkdir($destination, 0755, true) && ! is_dir($destination)) {
            throw new RuntimeException(sprintf('Directory "%s" was not created', $destination));
        }

        $files = scandir($source);
        foreach ($files as $file) {
            if ($file === '.') {
                continue;
            }

            if ($file === '..') {
                continue;
            }

            $sourceFile = $source.'/'.$file;
            $destinationFile = $destination.'/'.$file;
            if (is_dir($sourceFile)) {
                self::copy($sourceFile, $destinationFile);
            } else {
                copy($sourceFile, $destinationFile);
            }
        }
    }
}
