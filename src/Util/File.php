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

namespace Cecil\Util;

use Cecil\Exception\RuntimeException;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Mime\MimeTypes;

/**
 * File utility class.
 *
 * This class provides various utility methods for file handling,
 * including reading file contents, getting media types and extensions,
 * reading EXIF data, and checking if files are remote.
 */
class File
{
    /** @var Filesystem|null */
    protected static $fs;

    /**
     * Returns a Symfony\Component\Filesystem instance.
     */
    public static function getFS(): Filesystem
    {
        if (!self::$fs instanceof Filesystem) {
            self::$fs = new Filesystem();
        }

        return self::$fs;
    }

    /**
     * Maximum number of HTTP redirects followed when fetching a remote file.
     */
    public const REMOTE_MAX_REDIRECTS = 10;

    /**
     * file_get_contents() function with error handler.
     *
     * A remote file is fetched only if its host, and the host of each HTTP redirect,
     * resolves to public IP addresses, or is listed in $allowedHosts (prevents SSRF).
     * The request is sent to the checked IP address, so the host is not resolved again (prevents DNS rebinding).
     *
     * @param string[] $allowedHosts Hosts allowed even if they resolve to a private or reserved IP address
     *
     * @throws RuntimeException When a remote URL targets a host that is not allowed
     */
    public static function fileGetContents(string $filename, ?string $userAgent = null, int $timeout = 30, array $allowedHosts = []): string|false
    {
        if (empty($filename)) {
            return false;
        }

        set_error_handler(
            function ($severity, $message, $file, $line) {
                // respects the error control operator (@)
                if (!(error_reporting() & $severity)) {
                    return false;
                }
                throw new \ErrorException($message, 0, $severity, $file, $line, null);
            }
        );

        try {
            $options = [
                'http' => [
                    'method'          => 'GET',
                    'follow_location' => false, // redirects are followed below, to check each of them
                    'timeout'         => $timeout,
                ],
            ];
            if (!empty($userAgent)) {
                $options['http']['header'] = "User-Agent: $userAgent";
            }
            $context = stream_context_create($options);

            if (!self::isRemote($filename)) {
                return file_get_contents($filename, false, $context);
            }

            $url = $filename;
            for ($redirects = 0; $redirects <= self::REMOTE_MAX_REDIRECTS; $redirects++) {
                // the request is sent to the checked IP address, without resolving the host again (prevents DNS rebinding)
                $ip = self::resolveRemoteHost($url, $allowedHosts);
                [$requestUrl, $requestOptions] = $ip === null ? [$url, $options] : self::pinRemoteRequest($url, $ip, $options);
                if (false === $handle = fopen($requestUrl, 'r', false, stream_context_create($requestOptions))) {
                    return false;
                }
                $headers = stream_get_meta_data($handle)['wrapper_data'] ?? [];
                $content = stream_get_contents($handle);
                fclose($handle);
                $location = \is_array($headers) ? self::getRedirectLocation($headers) : null;
                if ($location === null) {
                    return $content;
                }
                $url = self::resolveUrl($url, $location);
                if (!preg_match('~^https?://~i', $url)) {
                    return false;
                }
            }

            // too many redirects
            return false;
        } catch (\ErrorException) {
            return false;
        } finally {
            restore_error_handler();
        }
    }

    /**
     * Checks that the host of a remote URL is allowed:
     * listed in $allowedHosts, or resolving only to public IP addresses
     * (not loopback, private, link-local or reserved, like cloud metadata services).
     *
     * @param string[] $allowedHosts
     *
     * @throws RuntimeException
     */
    public static function assertRemoteHostAllowed(string $url, array $allowedHosts = []): void
    {
        self::resolveRemoteHost($url, $allowedHosts);
    }

    /**
     * Checks that the host of a remote URL is allowed (see assertRemoteHostAllowed())
     * and returns the IP address to connect to, or null if the host is listed in $allowedHosts.
     *
     * @param string[] $allowedHosts
     *
     * @throws RuntimeException
     */
    private static function resolveRemoteHost(string $url, array $allowedHosts = []): ?string
    {
        $host = parse_url($url, PHP_URL_HOST);
        if (!\is_string($host) || $host === '') {
            throw new RuntimeException(\sprintf('Unable to get the host of the remote URL "%s".', $url));
        }
        $host = rtrim(strtolower(trim($host, '[]')), '.');

        $allowedHosts = array_map(fn ($allowedHost) => rtrim(strtolower(trim((string) $allowedHost, '[]')), '.'), $allowedHosts);
        if (\in_array($host, $allowedHosts, true)) {
            return null;
        }

        $ips = self::resolveHost($host);
        if (empty($ips)) {
            throw new RuntimeException(\sprintf('Unable to resolve the host "%s" of the remote URL "%s".', $host, $url));
        }
        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE) === false) {
                throw new RuntimeException(\sprintf(
                    'The remote URL "%s" is not allowed: its host "%s" resolves to a non-public IP address (%s). Add the host to the "assets.remote.allowed_hosts" configuration option to allow it.',
                    $url,
                    $host,
                    $ip
                ));
            }
        }

        // IPv4 addresses come first
        return $ips[0];
    }

    /**
     * Returns the URL and the stream context options to request a remote URL from the given IP address:
     * the host is not resolved again by the HTTP stream wrapper, and is sent in the "Host" header
     * (and used for the TLS SNI and certificate verification).
     *
     * @param array<string, array<string, mixed>> $options
     *
     * @return array{string, array<string, array<string, mixed>>}
     */
    private static function pinRemoteRequest(string $url, string $ip, array $options): array
    {
        $parts = parse_url($url);
        if (!\is_array($parts) || !isset($parts['scheme'], $parts['host'])) {
            throw new RuntimeException(\sprintf('Unable to parse the remote URL "%s".', $url));
        }
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $address = str_contains($ip, ':') ? "[$ip]" : $ip;
        $pinnedUrl = strtolower($parts['scheme']) . '://' . $address . $port . ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');

        $headers = ['Host: ' . $parts['host'] . $port];
        // credentials of the URL are sent as the stream wrapper does
        if (isset($parts['user'])) {
            $headers[] = 'Authorization: Basic ' . base64_encode(urldecode($parts['user']) . ':' . urldecode($parts['pass'] ?? ''));
        }
        foreach ((array) ($options['http']['header'] ?? []) as $header) {
            $headers[] = (string) $header;
        }
        $options['http']['header'] = $headers;
        $options['ssl']['peer_name'] = trim($parts['host'], '[]');

        return [$pinnedUrl, $options];
    }

    /**
     * Returns the IP addresses (IPv4 and IPv6) of a host.
     *
     * @return string[]
     */
    private static function resolveHost(string $host): array
    {
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return [$host];
        }
        $ips = gethostbynamel($host) ?: [];
        // gethostbynamel() also resolves numeric forms (e.g. "2130706433" or "0x7f.1")
        if (filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && \function_exists('dns_get_record')) {
            foreach (@dns_get_record($host, DNS_AAAA) ?: [] as $record) {
                if (isset($record['ipv6'])) {
                    $ips[] = $record['ipv6'];
                }
            }
        }

        return array_values(array_unique($ips));
    }

    /**
     * Returns the "Location" header of an HTTP redirect response, or null.
     *
     * @param array<mixed> $headers
     */
    private static function getRedirectLocation(array $headers): ?string
    {
        if (!isset($headers[0]) || !preg_match('#^HTTP/\S+\s+(\d{3})#i', (string) $headers[0], $matches)) {
            return null;
        }
        $status = (int) $matches[1];
        if ($status < 300 || $status > 399 || $status === 304) {
            return null;
        }
        foreach ($headers as $header) {
            if (preg_match('#^Location:\s*(.+)$#i', trim((string) $header), $matches)) {
                return trim($matches[1]);
            }
        }

        return null;
    }

    /**
     * Resolves a redirect location against the URL of the request.
     */
    private static function resolveUrl(string $baseUrl, string $location): string
    {
        // absolute URL
        if (preg_match('#^[a-z][a-z0-9+.\-]*:#i', $location)) {
            return $location;
        }
        $base = parse_url($baseUrl);
        $scheme = $base['scheme'] ?? 'http';
        // scheme relative URL
        if (str_starts_with($location, '//')) {
            return "$scheme:$location";
        }
        $origin = "$scheme://" . ($base['host'] ?? '') . (isset($base['port']) ? ':' . $base['port'] : '');
        // absolute path
        if (str_starts_with($location, '/')) {
            return $origin . $location;
        }
        // relative path
        $path = $base['path'] ?? '/';

        return $origin . substr($path, 0, (int) strrpos($path, '/') + 1) . $location;
    }

    /**
     * Returns the media type and subtype of a file.
     *
     * ie: ['text', 'text/plain']
     *
     * @return array{string, string}
     */
    public static function getMediaType(string $filename): array
    {
        try {
            if (false !== $subtype = mime_content_type($filename)) {
                return [explode('/', $subtype)[0], $subtype];
            }
            $mimeTypes = new MimeTypes();
            $subtype = $mimeTypes->guessMimeType($filename);
            if ($subtype === null) {
                throw new RuntimeException('Unable to guess the media type.');
            }

            return [explode('/', $subtype)[0], $subtype];
        } catch (\Exception $e) {
            throw new RuntimeException(\sprintf('Unable to get media type of "%s" (%s).', $filename, $e->getMessage()));
        }
    }

    /**
     * Returns the extension of a file.
     */
    public static function getExtension(string $filename): string
    {
        try {
            $ext = pathinfo($filename, \PATHINFO_EXTENSION);
            if (!empty($ext)) {
                return $ext;
            }
            // guess the extension
            $mimeTypes = new MimeTypes();
            $mimeType = $mimeTypes->guessMimeType($filename);
            if ($mimeType === null) {
                throw new RuntimeException('Unable to guess the media type.');
            }
            $exts = $mimeTypes->getExtensions($mimeType);

            return $exts[0];
        } catch (\Exception $e) {
            throw new RuntimeException(
                \sprintf('Unable to get extension of "%s".', $filename),
                previous: $e,
            );
        }
    }

    /**
     * exif_read_data() function with error handler.
     *
     * @return array<string, mixed>
     */
    public static function readExif(string $filename): array
    {
        if (empty($filename)) {
            return [];
        }

        set_error_handler(
            function ($severity, $message, $file, $line) {
                throw new \ErrorException($message, 0, $severity, $file, $line, null);
            }
        );

        try {
            if (!\function_exists('exif_read_data')) {
                throw new \ErrorException('`exif` extension is not available.');
            }
            $exif = exif_read_data($filename, null, true);
            if ($exif === false) {
                return [];
            }

            return $exif;
        } catch (\ErrorException) {
            return [];
        } finally {
            restore_error_handler();
        }
    }

    /**
     * Returns the real path of a relative file path.
     */
    public static function getRealPath(string $path): string
    {
        // if file exists
        $filePath = realpath(\Cecil\Util::joinFile(__DIR__, '/../', $path));
        if ($filePath !== false) {
            return $filePath;
        }
        // if Phar
        if (Platform::isPhar()) {
            return \Cecil\Util::joinPath(Platform::getPharPath(), str_replace('../', '/', $path));
        }

        throw new RuntimeException(\sprintf('Unable to get the real path of file "%s".', $path));
    }

    /**
     * Tests if a file path is remote.
     */
    public static function isRemote(string $path): bool
    {
        return (bool) preg_match('~^(?:f|ht)tps?://~i', $path);
    }
}
