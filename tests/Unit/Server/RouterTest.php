<?php

/**
 * This file is part of Cecil.
 *
 * (c) Arnaud Ligny <arnaud@ligny.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Cecil\Test\Unit\Server;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\PhpExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Runs the local server router (resources/server/router.php) with the PHP built-in server.
 */
class RouterTest extends TestCase
{
    private static string $dir;
    private static int $port;
    private static ?Process $server = null;

    public static function setUpBeforeClass(): void
    {
        $fs = new Filesystem();
        self::$dir = sys_get_temp_dir() . '/cecil-router-test-' . bin2hex(random_bytes(4));
        $fs->mkdir([self::$dir . '/_site', self::$dir . '/_site-private']);
        $fs->dumpFile(self::$dir . '/_site/index.html', '<html><body>home</body></html>');
        $fs->dumpFile(self::$dir . '/_site/style.css', 'body{}');
        $fs->dumpFile(self::$dir . '/_site-private/foo.txt', 'SECRET-SIBLING');
        $fs->dumpFile(self::$dir . '/404.html', 'SECRET-PARENT-404');
        $fs->copy(\dirname(__DIR__, 3) . '/resources/server/router.php', self::$dir . '/router.php');

        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertNotFalse($socket);
        self::$port = (int) substr((string) strrchr((string) stream_socket_get_name($socket, false), ':'), 1);
        fclose($socket);

        $php = (new PhpExecutableFinder())->find(false);
        self::assertNotFalse($php);
        self::$server = new Process([$php, '-S', '127.0.0.1:' . self::$port, '-t', self::$dir . '/_site', self::$dir . '/router.php'], self::$dir);
        self::$server->start();

        // waits for the server to be ready
        for ($i = 0; $i < 50; $i++) {
            $connection = @fsockopen('127.0.0.1', self::$port);
            if ($connection !== false) {
                fclose($connection);

                return;
            }
            usleep(100000);
        }
        self::fail('PHP built-in server did not start.');
    }

    public static function tearDownAfterClass(): void
    {
        self::$server?->stop();
        (new Filesystem())->remove(self::$dir);
    }

    public function testServesFileInDocumentRoot(): void
    {
        [$status, $body] = $this->request('/style.css');

        self::assertSame(200, $status);
        self::assertSame('body{}', $body);
    }

    public function testServesDirectoryIndex(): void
    {
        [$status, $body] = $this->request('/');

        self::assertSame(200, $status);
        self::assertStringContainsString('home', $body);
    }

    #[DataProvider('traversalProvider')]
    public function testRejectsPathTraversal(string $path): void
    {
        [$status, $body] = $this->request($path);

        self::assertSame(404, $status);
        self::assertStringNotContainsString('SECRET', $body);
    }

    public static function traversalProvider(): array
    {
        return [
            'sibling directory sharing the document root prefix' => ['/../_site-private/foo.txt'],
            'encoded slash'                                      => ['/..%2f_site-private/foo.txt'],
            'parent 404 page lookup'                             => ['/../missing/page'],
        ];
    }

    /**
     * Sends a raw HTTP request, so that the path is not normalized.
     *
     * @return array{int, string}
     */
    private function request(string $path): array
    {
        $connection = fsockopen('127.0.0.1', self::$port, $errno, $errstr, 5);
        self::assertNotFalse($connection, $errstr);
        fwrite($connection, "GET $path HTTP/1.1\r\nHost: 127.0.0.1\r\nConnection: close\r\n\r\n");
        $response = stream_get_contents($connection);
        fclose($connection);

        [$headers, $body] = explode("\r\n\r\n", (string) $response, 2) + [1 => ''];
        preg_match('#^HTTP/\S+ (\d{3})#', $headers, $matches);

        return [(int) ($matches[1] ?? 0), $body];
    }
}
