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

namespace Cecil;

use Cecil\BuildContextInterface;
use Cecil\Builder;
use Cecil\Exception\RuntimeException;
use Cecil\Util;
use Psr\SimpleCache\CacheInterface;

/**
 * Cache class.
 *
 * Provides methods to manage cache files for assets, pages, and other data.
 */
class Cache implements CacheInterface
{
    /** Reserved characters that cannot be used in a key */
    public const string RESERVED_CHARACTERS = '{}()/\@:';
    private const string SHARD_DELIMITER = '-';
    /** Maximum key length (NTFS filename length limit is 255 characters) */
    private const int KEY_MAX_LENGTH = 200;
    /** Maximum size of a serialized entry kept in memory */
    private const int MEMORY_MAX_SIZE = 65536;
    /** Maximum size of all the serialized entries kept in memory */
    private const int MEMORY_MAX_TOTAL_SIZE = 8388608;

    /**
     * Serialized entries read or written during the current build, by cache file:
     * avoids reading again and again the same files (e.g.: an asset used by each page).
     *
     * @var array<string, string>
     */
    private static array $memory = [];

    /** Total size of the serialized entries kept in memory */
    private static int $memorySize = 0;

    /** Build ID the in-memory entries belong to */
    private static ?string $memoryBuildId = null;

    /** @var BuildContextInterface */
    protected $builder;

    /** @var string */
    protected $cacheDir;

    public function __construct(BuildContextInterface $builder, string $pool = '')
    {
        $this->builder = $builder;
        $this->cacheDir = Util::joinFile($builder->getConfig()->getCachePath(), $pool);
    }

    /**
     * {@inheritdoc}
     */
    public function set($key, $value, $ttl = null): bool
    {
        try {
            $key = self::sanitizeKey($key);
            $this->prune($key);
            // put file content in a dedicated file
            $hasContentFile = false;
            if (\is_array($value) && !empty($value['content']) && !empty($value['path'])) {
                Util\File::getFS()->dumpFile($this->getContentFile($value['path']), $value['content']);
                unset($value['content']);
                $hasContentFile = true;
            }
            // serialize data
            $data = serialize([
                'value'        => $value,
                'expiration'   => $ttl === null ? null : time() + $this->duration($ttl),
                'content_file' => $hasContentFile, // entry owns the content file (and can remove it)
            ]);
            Util\File::getFS()->dumpFile($file = $this->getFile($key), $data);
            self::remember($file, $data);
        } catch (\Exception $e) {
            $this->builder->getLogger()->error($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function has($key): bool
    {
        $key = self::sanitizeKey($key);
        $file = $this->getFile($key);
        if (self::recall($file) === null && !Util\File::getFS()->exists($file)) {
            return false;
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function get($key, $default = null): mixed
    {
        return $this->getValue($key, $default, true);
    }

    /**
     * Gets a value without loading its dedicated content file (if any).
     * Useful to handle large files (e.g.: audio, video) without keeping their content in memory.
     *
     * @see getContentFile() to retrieve the content file path
     */
    public function getWithoutContent(string $key, mixed $default = null): mixed
    {
        return $this->getValue($key, $default, false);
    }

    /**
     * Gets a value, with or without its dedicated content file.
     */
    private function getValue(string $key, mixed $default, bool $withContent): mixed
    {
        try {
            $key = self::sanitizeKey($key);
            $file = $this->getFile($key);
            // return default value if file doesn't exists
            if (null === $content = self::recall($file)) {
                if (false === $content = Util\File::fileGetContents($file)) {
                    return $default;
                }
                self::remember($file, $content);
            }
            // unserialize data
            $data = unserialize($content);
            // check expiration
            if ($data['expiration'] !== null && $data['expiration'] <= time()) {
                $this->builder->getLogger()->debug(\sprintf('Cache expired: "%s"', $key));
                // remove expired cache file
                $this->delete($key);

                return $default;
            }
            // get content from dedicated file
            if ($withContent && \is_array($data['value']) && isset($data['value']['path'])) {
                if (false !== $content = Util\File::fileGetContents($this->getContentFile($data['value']['path']))) {
                    $data['value']['content'] = $content;
                }
            }
        } catch (\Exception $e) {
            $this->builder->getLogger()->error($e->getMessage());

            return $default;
        }

        return $data['value'];
    }

    /**
     * {@inheritdoc}
     */
    public function delete($key): bool
    {
        try {
            $key = self::sanitizeKey($key);
            $this->removeCacheEntry($this->getFile($key));
            $this->prune($key);
        } catch (\Exception $e) {
            $this->builder->getLogger()->error($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function clear(): bool
    {
        try {
            foreach (array_keys(self::$memory) as $file) {
                if (str_starts_with($file, $this->cacheDir)) {
                    self::forget($file);
                }
            }
            Util\File::getFS()->remove($this->cacheDir);
        } catch (\Exception $e) {
            $this->builder->getLogger()->error($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function getMultiple($keys, $default = null): iterable
    {
        throw new \Exception(\sprintf('%s::%s not yet implemented.', __CLASS__, __FUNCTION__));
    }

    /**
     * {@inheritdoc}
     *
     * @param iterable<string, mixed> $values
     */
    public function setMultiple($values, $ttl = null): bool
    {
        throw new \Exception(\sprintf('%s::%s not yet implemented.', __CLASS__, __FUNCTION__));
    }

    /**
     * {@inheritdoc}
     */
    public function deleteMultiple($keys): bool
    {
        throw new \Exception(\sprintf('%s::%s not yet implemented.', __CLASS__, __FUNCTION__));
    }

    /**
     * Creates key: "$name_$tags__HASH__VERSION".
     *
     * The $name is generated from the $value (string, Asset, or file) and can be customized with the $name parameter.
     * The $tags are generated from the $tags parameter and can be used to add extra information to the key (e.g., options used to process the value). They are optional and can be empty.
     * The $hash is generated from the $value and is used to identify the content. It is generated with a fast non-cryptographic hash function (xxh128) to ensure good performance.
     * The $version is the Cecil version, used to invalidate cache when Cecil is updated.
     * The key is sanitized to remove reserved characters and ensure it is a valid file name. It is also shortened to 200 characters to avoid issues with file system limits (see shortenKey()).
     *
     * @param array<string, mixed>|null $tags
     *
     * @throws \InvalidArgumentException if the $value type is not supported or if the generated key contains reserved characters.
     */
    public function createKey(mixed $value, ?string $name = null, ?array $tags = null): string
    {
        // string
        if (\is_string($value)) {
            $name .= '-' . hash('adler32', $value);
            $hash = hash('xxh128', $value);
        }

        // asset
        if ($value instanceof Asset) {
            $name = "{$value['_path']}_{$value['ext']}";
            // bundle: distinguishes bundles sharing the same filename (e.g.: default "styles.css")
            if (\is_array($value['files']) && \count($value['files']) > 1) {
                $name .= '_' . hash('adler32', implode('|', $value['files']));
            }
            $hash = $value['hash'];
        }

        // file
        if ($value instanceof \Symfony\Component\Finder\SplFileInfo) {
            $name = $value->getRelativePathname();
            $hash = hash_file('xxh128', $value->getRealPath());
        }

        if (empty($name) or empty($hash)) {
            throw new \InvalidArgumentException(\sprintf('Unable to create cache key: invalid value type "%s".', get_debug_type($value)));
        }

        // tags
        $t = $tags;
        $tags = [];
        if ($t !== null) {
            foreach ($t as $key => $value) {
                switch (\gettype($value)) {
                    case 'boolean':
                        if ($value === true) {
                            $tags[] = str_replace('_', '', $key);
                        }
                        break;
                    case 'string':
                    case 'integer':
                        if (!empty($value)) {
                            $tags[] = substr($key, 0, 1) . $value;
                        }
                        break;
                }
            }
        }
        if (\count($tags) > 0) {
            $name .= '_' . implode('_', $tags);
        }

        $name = self::sanitizeKey($name, shorten: false);

        return self::shortenKey(\sprintf('%s__%s__%s', $name, $hash, Builder::getVersion()));
    }

    /**
     * Clear cache by pattern.
     */
    public function clearByPattern(string $pattern): int
    {
        try {
            if (!Util\File::getFS()->exists($this->cacheDir)) {
                throw new RuntimeException(\sprintf('The cache directory "%s" does not exist.', $this->cacheDir));
            }
            $fileCount = 0;
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($this->cacheDir),
                \RecursiveIteratorIterator::SELF_FIRST
            );
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'ser') {
                    if (preg_match('/' . $pattern . '/i', $file->getPathname())) {
                        $this->removeCacheEntry($file->getPathname());
                        $fileCount++;
                        $this->builder->getLogger()->debug(\sprintf('Cache removed: "%s"', trim(Util\File::getFS()->makePathRelative($file->getPathname(), $this->builder->getConfig()->getCachePath()), '/')));
                    }
                }
            }
        } catch (\Exception $e) {
            $this->builder->getLogger()->error($e->getMessage());

            return 0;
        }

        return $fileCount;
    }

    /**
     * Returns cache content file from path.
     */
    public function getContentFile(string $path): string
    {
        $path = str_replace(['https://', 'http://'], '', $path); // remove protocol (if URL)

        return Util::joinFile($this->cacheDir, '_files', $path);
    }

    /**
     * Returns cache file from key.
     */
    private function getFile(string $key): string
    {
        [$targetDir, $fileName] = $this->resolveShard($key);

        return Util::joinFile($targetDir, "$fileName.ser");
    }

    /**
     * Prepares and validate $key.
     *
     * @throws \InvalidArgumentException if the $key contains reserved characters.
     */
    private static function sanitizeKey(string $key, bool $shorten = true): string
    {
        $key = str_replace(['https://', 'http://'], '', $key); // remove protocol (if URL)
        $key = Util\Slugifier::slugify($key);                       // slugify
        $key = trim($key, '/');                                // remove leading/trailing slashes
        $key = str_replace(['\\', '/'], ['-', '-'], $key);     // replace slashes by hyphens
        if ($shorten) {
            $key = self::shortenKey($key);                     // shorten to 200 characters, keeping the key unique
        }

        if (false !== strpbrk($key, self::RESERVED_CHARACTERS)) {
            throw new \InvalidArgumentException(\sprintf('Cache key "%s" contains reserved characters "%s".', $key, self::RESERVED_CHARACTERS));
        }

        return $key;
    }

    /**
     * Shortens $key to KEY_MAX_LENGTH characters, keeping it unique.
     *
     * Only the "name" part (before the first "__") is truncated, and a hash of the full name is appended,
     * to preserve the "__hash__version" suffix used by prune() and resolveShard().
     * The result is stable: shortening an already shortened key returns it unchanged.
     */
    private static function shortenKey(string $key): string
    {
        if (\strlen($key) <= self::KEY_MAX_LENGTH) {
            return $key;
        }
        $parts = explode('__', $key, 2);
        $name = $parts[0];
        $suffix = isset($parts[1]) ? "__{$parts[1]}" : '';
        $hash = hash('xxh32', $name);
        $length = self::KEY_MAX_LENGTH - \strlen($suffix) - \strlen($hash) - 1;
        // suffix is too long to be preserved: hash the whole key
        if ($length < 1) {
            $hash = hash('xxh128', $key);

            return substr($key, 0, self::KEY_MAX_LENGTH - \strlen($hash) - 1) . '-' . $hash;
        }

        return substr($name, 0, $length) . '-' . $hash . $suffix;
    }

    /**
     * Removes previous cache files.
     */
    private function prune(string $key): bool
    {
        try {
            $keyAsArray = explode('__', self::sanitizeKey($key));
            // if 2 or more parts (with hash), remove all files with the same first part
            // pattern: `name__hash__version`
            if (!empty($keyAsArray[0]) && \count($keyAsArray) >= 2) {
                $prefix = $keyAsArray[0];
                [$targetDir, $filenamePrefix] = $this->resolveShard(\sprintf('%s__', $prefix));

                if (!Util\File::getFS()->exists($targetDir)) {
                    return true;
                }

                $iterator = new \DirectoryIterator($targetDir);
                foreach ($iterator as $file) {
                    if (!$file->isFile()) {
                        continue;
                    }
                    $fileNameWithoutExtension = pathinfo($file->getFilename(), PATHINFO_FILENAME);
                    if (str_starts_with($fileNameWithoutExtension, $filenamePrefix)) {
                        $this->removeCacheEntry($file->getPathname());
                    }
                }
            }
        } catch (\Exception $e) {
            $this->builder->getLogger()->error($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * Returns target cache directory and filename/key suffix according to sharding rules.
     *
     * @return array{string, string}
     */
    private function resolveShard(string $key): array
    {
        // Keep shard detection aligned with getFile historical behavior:
        // detect a shard from the part before "__", then split the full key at the first delimiter.
        $prefixBeforeHashSegments = explode(self::SHARD_DELIMITER, explode('__', $key)[0], 2);
        $fullKeyShardSegments = explode(self::SHARD_DELIMITER, $key, 2);
        $hasShardPrefix = \count($prefixBeforeHashSegments) === 2;
        $hasFullKeyShard = \count($fullKeyShardSegments) === 2 && !empty($fullKeyShardSegments[1]);
        if ($hasShardPrefix && $hasFullKeyShard) {
            return [Util::joinFile($this->cacheDir, $fullKeyShardSegments[0]), $fullKeyShardSegments[1]];
        }

        return [$this->cacheDir, $key];
    }

    /**
     * Convert the various expressions of a TTL value into duration in seconds.
     */
    protected function duration(int|\DateInterval $ttl): int
    {
        if (\is_int($ttl)) {
            return $ttl;
        }

        return (int) $ttl->d * 86400 + $ttl->h * 3600 + $ttl->i * 60 + $ttl->s;
    }

    /**
     * Removes the cache content file.
     */
    protected function deleteContentFile(string $path): bool
    {
        try {
            Util\File::getFS()->remove($this->getContentFile($path));
        } catch (\Exception $e) {
            $this->builder->getLogger()->error($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * Removes a cache metadata file and its dedicated content file if any.
     * The content file is kept if the entry did not write it, as it may be shared with another entry with the same path
     * (e.g.: an asset "locate" entry and its processed entry, when the path is not fingerprinted).
     */
    private function removeCacheEntry(string $path): void
    {
        self::forget($path);
        $data = $this->getStoredCacheData($path);
        Util\File::getFS()->remove($path);
        if ($data === null || !\is_array($data['value'] ?? null) || empty($data['value']['path'])) {
            return;
        }
        // entries stored before the `content_file` flag was introduced are considered as owning their content file
        if ($data['content_file'] ?? true) {
            $this->deleteContentFile((string) $data['value']['path']);
        }
    }

    /**
     * Extracts the stored cache data (value, expiration, etc.) from a metadata file.
     *
     * @return array<string, mixed>|null
     */
    private function getStoredCacheData(string $path): ?array
    {
        if (pathinfo($path, \PATHINFO_EXTENSION) !== 'ser') {
            return null;
        }

        $content = Util\File::fileGetContents($path);
        if ($content === false) {
            return null;
        }

        $data = unserialize($content);
        if (!\is_array($data)) {
            return null;
        }

        return $data;
    }

    /**
     * Keeps a serialized entry in memory, for the current build.
     * The least recently used entries are forgotten beyond MEMORY_MAX_TOTAL_SIZE.
     */
    private static function remember(string $file, string $content): void
    {
        if (self::$memoryBuildId !== Builder::getBuildId()) {
            self::$memory = [];
            self::$memorySize = 0;
            self::$memoryBuildId = Builder::getBuildId();
        }
        // a previous value of this entry must not be read anymore
        self::forget($file);
        if (\strlen($content) > self::MEMORY_MAX_SIZE) {
            return;
        }
        self::$memory[$file] = $content;
        self::$memorySize += \strlen($content);
        while (self::$memorySize > self::MEMORY_MAX_TOTAL_SIZE) {
            self::forget((string) array_key_first(self::$memory));
        }
    }

    /**
     * Returns a serialized entry kept in memory during the current build, or null.
     */
    private static function recall(string $file): ?string
    {
        if (self::$memoryBuildId !== Builder::getBuildId() || !isset(self::$memory[$file])) {
            return null;
        }
        // the most recently used entry is moved last
        $content = self::$memory[$file];
        unset(self::$memory[$file]);
        self::$memory[$file] = $content;

        return $content;
    }

    /**
     * Forgets an entry kept in memory.
     */
    private static function forget(string $file): void
    {
        if (isset(self::$memory[$file])) {
            self::$memorySize -= \strlen(self::$memory[$file]);
            unset(self::$memory[$file]);
        }
    }
}
