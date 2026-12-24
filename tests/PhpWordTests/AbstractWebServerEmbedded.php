<?php

/**
 * This file is part of PHPWord - A pure PHP library for reading and writing
 * word processing documents.
 *
 * PHPWord is free software distributed under the terms of the GNU Lesser
 * General Public License version 3 as published by the Free Software Foundation.
 *
 * For the full copyright and license information, please read the LICENSE
 * file that was distributed with this source code. For the full list of
 * contributors, visit https://github.com/PHPOffice/PHPWord/contributors.
 *
 * @see         https://github.com/PHPOffice/PHPWord
 *
 * @license     http://www.gnu.org/licenses/lgpl.txt LGPL version 3
 */

namespace PhpOffice\PhpWordTests;

use Symfony\Component\Process\Process;

abstract class AbstractWebServerEmbedded extends \PHPUnit\Framework\TestCase
{
    private static $httpServer;

    private const HOST = 'localhost';
    private const PORT = 8081;
    private const SERVER = self::HOST . ':' . self::PORT;

    public static function setUpBeforeClass(): void
    {
        self::$httpServer = new Process([
            PHP_BINARY,
            '-S',
            self::SERVER,
            '-t',
            __DIR__,
        ]);
        self::$httpServer->start();
        $deadline = microtime(true) + 5.0; // wait up to 5 seconds
        while (microtime(true) < $deadline) {
            $fp = @fsockopen(self::HOST, self::PORT, $errno, $errstr, 0.1);
            if ($fp !== false) {
                fclose($fp);

                return;
            }
            usleep(50_000); // 50ms
        }
    }

    public static function tearDownAfterClass(): void
    {
        self::$httpServer->stop();
    }

    protected static function getBaseUrl()
    {
        return 'http://' . self::SERVER;
    }

    protected static function getRemoteImageUrl()
    {
        if (self::$httpServer) {
            return self::getBaseUrl() . '/_files/images/new-php-logo.png';
        }

        return 'https://www.php.net/images/logos/new-php-logo.png';
    }

    protected static function getRemoteImageUrlWithoutExtension(): string
    {
        if (self::$httpServer) {
            return self::getBaseUrl() . '/_files/images/new-php-logo';
        }

        return 'http://placekitten.com/200/300';
    }

    protected static function getRemoteGifImageUrl()
    {
        if (self::$httpServer) {
            return self::getBaseUrl() . '/_files/images/mario.gif';
        }

        return 'https://www.php.net/images/logos/php-med-trans-light.gif';
    }

    protected static function getRemoteBmpImageUrl()
    {
        if (self::$httpServer) {
            return self::getBaseUrl() . '/_files/images/duke_nukem.bmp';
        }

        return 'https://examplefiles.org/files/images/bmp-example-file-download-500x500.bmp';
    }
}
