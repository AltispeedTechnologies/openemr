<?php

/**
 * The language CSV importer reads lines longer than 1,000 bytes whole without PHP 8.4 deprecation warnings.
 *
 * @package   OpenEMR
 * @link      https://www.open-emr.org
 * @author    Simon Quigley <squigley@altispeed.com>
 * @copyright Copyright (c) 2027 Simon Quigley
 * @license   https://github.com/openemr/openemr/blob/master/LICENSE GNU General Public License 3
 */

declare(strict_types=1);

namespace OpenEMR\Tests\Isolated\Language;

use PHPUnit\Framework\TestCase;

final class LanguageCsvLineLengthTest extends TestCase
{
    private const VALIDATE_CSV = __DIR__ . '/../../../../interface/language/csv/validate_csv.php';
    private const UTILITIES = __DIR__ . '/../../../../interface/language/csv/translation_utilities.php';

    public function testImporterReadsUnlimitedLineLengthWithExplicitEscape(): void
    {
        foreach ([self::VALIDATE_CSV, self::UTILITIES] as $path) {
            $source = file_get_contents($path);
            self::assertIsString($source);
            self::assertStringNotContainsString('fgetcsv($handle, 1000,', $source, $path);
            self::assertStringContainsString('fgetcsv($handle, 0, ",", \'"\', \'\\\\\')', $source, $path);
        }
    }

    public function testUtf8FopenReadAndUnlimitedFgetcsvKeepA1200ByteRowIntact(): void
    {
        require_once self::UTILITIES;
        $tmp = tempnam(sys_get_temp_dir(), 'oe_lang_csv_');
        self::assertIsString($tmp);
        $definition = str_repeat('a', 1200);
        file_put_contents($tmp, "long_constant,{$definition}\n");
        try {
            $handle = utf8_fopen_read($tmp);
            self::assertIsResource($handle);
            $rows = [];
            while (($data = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $rows[] = $data;
            }
            fclose($handle);
            self::assertCount(1, $rows);
            self::assertSame(['long_constant', $definition], $rows[0]);
        } finally {
            @unlink($tmp);
        }
    }
}
