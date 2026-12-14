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

namespace Cecil\Test\Unit\Util;

use Cecil\Exception\RuntimeException;
use Cecil\Util\File;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\PhpExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Remote files fetching: SSRF protection (non-public hosts and redirects).
 */
class FileRemoteTest extends TestCase
{
    private static string $dir;
    private static int $port;
    private static ?Process $server = null;

    public static function setUpBeforeClass(): void
    {
        self::$dir = sys_get_temp_dir() . '/cecil-file-remote-test-' . bin2hex(random_bytes(4));
        (new Filesystem())->dumpFile(self::$dir . '/router.php', <<<'PHP'
            <?php
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $port = $_SERVER['SERVER_PORT'];
            switch ($path) {
                case '/host':
                    echo $_SERVER['HTTP_HOST'] ?? '';
                    break;
                case '/secret':
                    echo 'SECRET';
                    break;
                case '/redirect-relative':
                    header('Location: /secret', true, 302);
                    break;
                case '/redirect-to-localhost':
                    header("Location: http://localhost:$port/secret", true, 302);
                    break;
                case '/redirect-to-metadata':
                    header('Location: http://169.254.169.254/latest/meta-data/', true, 301);
                    break;
                case '/redirect-loop':
                    header('Location: /redirect-loop', true, 302);
                    break;
                default:
                    http_response_code(404);
            }
            PHP);

        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertNotFalse($socket);
        self::$port = (int) substr((string) strrchr((string) stream_socket_get_name($socket, false), ':'), 1);
        fclose($socket);

        $php = (new PhpExecutableFinder())->find(false);
        self::assertNotFalse($php);
        self::$server = new Process([$php, '-S', '127.0.0.1:' . self::$port, self::$dir . '/router.php'], self::$dir);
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

    public function testRejectsLoopbackHostByDefault(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('non-public IP address');

        File::fileGetContents($this->url('/secret'));
    }

    public function testFetchesAllowedHost(): void
    {
        self::assertSame('SECRET', File::fileGetContents($this->url('/secret'), allowedHosts: ['127.0.0.1']));
    }

    public function testFollowsRedirectOnAllowedHost(): void
    {
        self::assertSame('SECRET', File::fileGetContents($this->url('/redirect-relative'), allowedHosts: ['127.0.0.1']));
    }

    public function testRejectsRedirectToHostNotAllowed(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('"localhost"');

        File::fileGetContents($this->url('/redirect-to-localhost'), allowedHosts: ['127.0.0.1']);
    }

    public function testRejectsRedirectToCloudMetadata(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('169.254.169.254');

        File::fileGetContents($this->url('/redirect-to-metadata'), allowedHosts: ['127.0.0.1']);
    }

    public function testStopsAfterTooManyRedirects(): void
    {
        self::assertFalse(File::fileGetContents($this->url('/redirect-loop'), allowedHosts: ['127.0.0.1']));
    }

    public function testReturnsFalseOnHttpError(): void
    {
        self::assertFalse(File::fileGetContents($this->url('/missing'), allowedHosts: ['127.0.0.1']));
    }

    #[DataProvider('nonPublicUrlProvider')]
    public function testAssertRemoteHostAllowedRejectsNonPublicAddresses(string $url): void
    {
        $this->expectException(RuntimeException::class);

        File::assertRemoteHostAllowed($url);
    }

    public static function nonPublicUrlProvider(): array
    {
        return [
            'IPv4 loopback'            => ['http://127.0.0.1/'],
            'localhost'                => ['http://localhost/'],
            'cloud metadata'           => ['http://169.254.169.254/latest/meta-data/'],
            'private 10/8'             => ['http://10.0.0.1/'],
            'private 172.16/12'        => ['https://172.16.0.1/'],
            'private 192.168/16'       => ['http://192.168.1.1/'],
            'shared address space'     => ['http://100.64.0.1/'],
            'unspecified'              => ['http://0.0.0.0/'],
            'decimal loopback'         => ['http://2130706433/'],
            'IPv6 loopback'            => ['http://[::1]/'],
            'IPv6 unique local'        => ['http://[fd00::1]/'],
            'IPv6 link-local'          => ['http://[fe80::1]/'],
            'IPv4-mapped IPv6'         => ['http://[::ffff:127.0.0.1]/'],
            'userinfo before loopback' => ['http://example.com@127.0.0.1/'],
            'no host'                  => ['http:///path'],
        ];
    }

    public function testAssertRemoteHostAllowedAcceptsPublicAddressAndAllowedHosts(): void
    {
        File::assertRemoteHostAllowed('https://8.8.8.8/');
        File::assertRemoteHostAllowed('https://[2001:4860:4860::8888]/');
        File::assertRemoteHostAllowed('http://LOCALHOST:8080/', ['localhost']);
        File::assertRemoteHostAllowed('http://[::1]/', ['[::1]']);
        File::assertRemoteHostAllowed('http://10.0.0.1/', ['10.0.0.1']);

        $this->addToAssertionCount(5);
    }

    public function testPinnedRequestIsSentToTheCheckedIpAddress(): void
    {
        // the host is not resolvable: the request must be sent to the given IP address, with the original "Host" header
        $host = 'rebinding.invalid:' . self::$port;
        [$url, $options] = $this->pinRemoteRequest("http://$host/host", '127.0.0.1', ['http' => ['timeout' => 5]]);

        self::assertSame('http://127.0.0.1:' . self::$port . '/host', $url);
        self::assertSame($host, file_get_contents($url, false, stream_context_create($options)));
    }

    public function testPinRemoteRequest(): void
    {
        [$url, $options] = $this->pinRemoteRequest(
            'HTTPS://user:p%40ss@Example.com:8443/path/file.css?v=1#fragment',
            '93.184.216.34',
            ['http' => ['method' => 'GET', 'header' => 'User-Agent: Cecil']]
        );
        self::assertSame('https://93.184.216.34:8443/path/file.css?v=1', $url);
        self::assertSame([
            'Host: Example.com:8443',
            'Authorization: Basic ' . base64_encode('user:p@ss'),
            'User-Agent: Cecil',
        ], $options['http']['header']);
        self::assertSame('GET', $options['http']['method']);
        self::assertSame('Example.com', $options['ssl']['peer_name']);

        [$url, $options] = $this->pinRemoteRequest('https://example.com', '2606:2800:220:1:248:1893:25c8:1946', []);
        self::assertSame('https://[2606:2800:220:1:248:1893:25c8:1946]/', $url);
        self::assertSame(['Host: example.com'], $options['http']['header']);
        self::assertSame('example.com', $options['ssl']['peer_name']);
    }

    /**
     * @param array<string, array<string, mixed>> $options
     *
     * @return array{string, array<string, array<string, mixed>>}
     */
    private function pinRemoteRequest(string $url, string $ip, array $options): array
    {
        return (new \ReflectionMethod(File::class, 'pinRemoteRequest'))->invoke(null, $url, $ip, $options);
    }

    private function url(string $path): string
    {
        return 'http://127.0.0.1:' . self::$port . $path;
    }
}
