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

use Cecil\Asset\Compiler as AssetCompiler;
use Cecil\Asset\Image;
use Cecil\Asset\Locator;
use Cecil\Asset\Optimizer as AssetOptimizer;
use Cecil\Builder;
use Cecil\Cache;
use Cecil\Config;
use Cecil\Exception\RuntimeException;
use Cecil\Url;
use Cecil\Util;
use wapmorgan\Mp3Info\Mp3Info;

/**
 * Asset class.
 *
 * Represents an asset (file) in the Cecil project.
 * Handles file locating, content reading, compiling, minifying, fingerprinting,
 * resizing images, and more.
 *
 * @implements \ArrayAccess<string, mixed>
 */
class Asset implements \ArrayAccess
{
    public const string IMAGE_THUMB = 'thumbnails';

    /** @var Builder */
    protected $builder;

    /** @var Config */
    protected $config;

    protected Cache $cache;

    /** @var array<string, mixed> */
    protected $data = [];

    /** @var array<string, mixed> Cache tags */
    protected $cacheTags = [];

    /**
     * Creates an Asset from a file path, an array of files path or an URL.
     * Options:
     * [
     *     'filename' => <string>,
     *     'ignore_missing' => <bool>,
     *     'fingerprint' => <bool>,
     *     'minify' => <bool>,
     *     'optimize' => <bool>,
     *     'fallback' => <string>,
     *     'useragent' => <string>,
     *     'language' => <string|null>,
     * ]
     *
     * @param Builder                   $builder
     * @param string|array<mixed>       $paths
     * @param array<string, mixed>|null $options
     *
     * @throws RuntimeException
     */
    public function __construct(Builder $builder, string|array $paths, array|null $options = null)
    {
        $this->builder = $builder;
        $this->config = $builder->getConfig();
        $this->cache = new Cache($this->builder, 'assets');
        $paths = \is_array($paths) ? $paths : [$paths];
        // checks path(s)
        array_walk($paths, function ($path) {
            // must be a string
            if (!\is_string($path)) {
                throw new RuntimeException(\sprintf('The path of an asset must be a string ("%s" given).', \gettype($path)));
            }
            // can't be empty
            if (empty($path)) {
                throw new RuntimeException('The path of an asset can\'t be empty.');
            }
            // can't be relative
            if (substr($path, 0, 2) == '..') {
                throw new RuntimeException(\sprintf('The path of asset "%s" is wrong: it must be directly relative to `assets` or `static` directory, or a remote URL.', $path));
            }
        });
        $this->data = [
            'file'     => '',    // absolute file path
            'files'    => [],    // array of absolute files path
            'missing'  => false, // if file not found but missing allowed: 'missing' is true
            '_path'    => '',    // original path
            'path'     => '',    // public path
            'url'      => null,  // URL if it's a remote file
            'ext'      => '',    // file extension
            'type'     => '',    // file type (e.g.: image, audio, video, etc.)
            'subtype'  => '',    // file media type (e.g.: image/png, audio/mp3, etc.)
            'size'     => 0,     // file size (in bytes)
            'width'    => null,  // width (in pixels)
            'height'   => null,  // height (in pixels)
            'exif'     => [],    // image exif data
            'duration' => null,  // audio or video duration
            'content'  => '',    // file content
            'hash'     => '',    // file content hash
        ];

        // handles options
        $options = array_merge(
            [
                'filename'       => '',
                'ignore_missing' => false,
                'fingerprint'    => $this->config->isEnabled('assets.fingerprint'),
                'minify'         => $this->config->isEnabled('assets.minify'),
                'optimize'       => $this->config->isEnabled('assets.images.optimize'),
                'fallback'       => '',
                'useragent'      => (string) $this->config->get('assets.remote.useragent.default'),
                'language'       => null,
            ],
            \is_array($options) ? $options : []
        );
        $language = null;
        if (isset($options['language']) && \is_scalar($options['language'])) {
            $language = (string) $options['language'];
            $language = $language === '' ? null : $language;
        }
        unset($options['language']);

        // cache for "locate file(s)"
        $locateCacheKey = \sprintf(
            '%s_locate%s__%s__%s',
            $options['filename'] ?: implode('_', $paths),
            $language ? '_' . $language : '',
            Builder::getBuildId(),
            Builder::getVersion()
        );

        // locate file(s) and get content
        if (!$this->cache->has($locateCacheKey)) {
            $pathsCount = \count($paths);
            for ($i = 0; $i < $pathsCount; $i++) {
                try {
                    $this->data['missing'] = false;
                    $locate = (new Locator($this->builder))->locate(
                        $paths[$i],
                        $options['fallback'],
                        $options['useragent'],
                        $language
                    );
                    $file = $locate['file'];
                    $path = $locate['path'];
                    $type = Util\File::getMediaType($file)[0];
                    if ($i > 0) { // bundle
                        self::checkBundleType($file, $type, (string) $this->data['ext'], (string) $this->data['type']);
                    }
                    $this->data['file'] = $file;
                    $this->data['files'][] = $file;
                    $this->data['path'] = $path;
                    $this->data['url'] = Util\File::isRemote($paths[$i]) ? $paths[$i] : null;
                    $this->data['ext'] = Util\File::getExtension($file);
                    $this->data['type'] = $type;
                    $this->data['subtype'] = Util\File::getMediaType($file)[1];
                    $this->data['size'] += filesize($file) ?: 0;
                    $this->data['content'] = self::appendFileContent($this->data['content'], $file, $pathsCount > 1);
                    $this->data['hash'] = hash('xxh128', $this->data['content']);
                    // bundle default filename
                    $filename = $options['filename'];
                    if ($pathsCount > 1 && empty($filename)) {
                        switch ($this->data['ext']) {
                            case 'scss':
                            case 'css':
                                $filename = 'styles.css';
                                break;
                            case 'js':
                                $filename = 'scripts.js';
                                break;
                            default:
                                throw new RuntimeException(\sprintf('Asset bundle supports %s files only.', '.scss, .css and .js'));
                        }
                    }
                    // apply bundle filename to path
                    if (!empty($filename)) {
                        $this->data['path'] = $filename;
                    }
                    // add leading slash
                    $this->data['path'] = '/' . ltrim($this->data['path'], '/');
                    $this->data['_path'] = $this->data['path'];
                } catch (RuntimeException $e) {
                    if ($options['ignore_missing']) {
                        $this->data['missing'] = true;
                        continue;
                    }
                    throw new RuntimeException(\sprintf('Unable to handle asset "%s".', $paths[$i]), previous: $e);
                }
            }
            // content is not cached here: its content file path (e.g.: the default bundle filename)
            // may be shared by different assets, and would be overwritten
            unset($this->data['content']);
            $this->cache->set($locateCacheKey, $this->data);
        }
        $this->data = $this->cache->getWithoutContent($locateCacheKey);

        // missing
        if ($this->isMissing()) {
            return;
        }

        // create cache tags from options
        $this->cacheTags = $options;
        // remove unnecessary cache tags
        unset($this->cacheTags['optimize'], $this->cacheTags['ignore_missing'], $this->cacheTags['fallback'], $this->cacheTags['useragent']);
        if (!\in_array($this->data['ext'], ['css', 'js', 'scss'])) {
            unset($this->cacheTags['minify']);
        }
        // optimize image?
        $optimize = false;
        $quality = (int) $this->config->get('assets.images.quality');
        if ($options['optimize'] && $this->data['type'] == 'image' && !$this->isImageInCdn()) {
            $optimize = true;
            $this->cacheTags['quality'] = $quality;
        }
        $cacheKey = $this->cache->createKey($this, tags: $this->cacheTags);
        if (!$this->cache->has($cacheKey)) {
            // loads content from source file(s) before processing (path may change)
            $this->data['content'] = '';
            foreach ($this->data['files'] as $file) {
                $this->data['content'] = self::appendFileContent($this->data['content'], $file, \count($this->data['files']) > 1);
            }
            // fingerprinting
            if ($options['fingerprint']) {
                $this->doFingerprint();
            }
            // compiling Sass files
            $this->doCompile();
            // minifying (CSS and JavaScript files)
            if ($options['minify']) {
                $this->doMinify();
            }
            // get width and height
            $this->data['width'] = $this->getWidth();
            $this->data['height'] = $this->getHeight();
            // get image exif
            if ($this->data['subtype'] == 'image/jpeg') {
                $this->data['exif'] = Util\File::readExif($this->data['file']);
            }
            // get duration
            if ($this->data['type'] == 'audio') {
                $this->data['duration'] = $this->getAudio()['duration'];
            }
            if ($this->data['type'] == 'video') {
                $this->data['duration'] = $this->getVideo()['duration'];
            }
            $this->cache->set($cacheKey, $this->data, $this->config->get('cache.assets.ttl'));
            $this->builder->getLogger()->debug(\sprintf('Asset cached: "%s"', $this->data['path']));
            // optimizing images files (in cache directory)
            if ($optimize) {
                $this->optimizeImage($this->cache->getContentFile($this->data['path']), $this->data['path'], $quality);
            }
        }
        $this->data = $this->cache->getWithoutContent($cacheKey);
    }

    /**
     * Returns path.
     */
    public function __toString(): string
    {
        $this->save();

        if ($this->isImageInCdn()) {
            return $this->buildImageCdnUrl();
        }

        return (string) new Url($this->builder, $this->data['path']);
    }

    /**
     * Implements \ArrayAccess.
     */
    public function offsetSet($offset, $value): void
    {
        if (!\is_null($offset)) {
            $this->data[$offset] = $value;
        }
    }

    /**
     * Implements \ArrayAccess.
     */
    public function offsetExists($offset): bool
    {
        if ($offset === 'content') {
            return $this->getContent() !== null;
        }

        return isset($this->data[$offset]);
    }

    /**
     * Implements \ArrayAccess.
     */
    public function offsetUnset($offset): void
    {
        unset($this->data[$offset]);
    }

    /**
     * Implements \ArrayAccess.
     */
    public function offsetGet($offset): mixed
    {
        if ($offset === 'content') {
            return $this->getContent();
        }

        return isset($this->data[$offset]) ? $this->data[$offset] : null;
    }

    /**
     * Returns content, loaded on demand from the cache content file.
     * Content is not kept in memory by default to avoid memory exhaustion with large files (e.g.: audio, video).
     */
    private function getContent(): ?string
    {
        if (!isset($this->data['content']) && !empty($this->data['path'])) {
            if (false !== $content = Util\File::fileGetContents($this->cache->getContentFile($this->data['path']))) {
                $this->data['content'] = $content;
            }
        }

        return $this->data['content'] ?? null;
    }

    /**
     * Saves the asset by adding its path to the build assets list.
     * Skips assets marked as missing and validates that the asset file exists in cache before adding it.
     *
     * @throws RuntimeException
     */
    public function save(): void
    {
        if ($this->isMissing()) {
            return;
        }

        if (empty($this->data['path'])) {
            throw new RuntimeException('Unable to add asset to assets list: missing path.');
        }

        $contentFile = $this->cache->getContentFile($this->data['path']);
        if (!Util\File::getFS()->exists($contentFile)) {
            $this->builder->getLogger()->warning(\sprintf('Asset "%s" not found in cache, trying to rebuild cache file.', $this->data['path']));
            if (!$this->rebuildContentCacheFile($contentFile)) {
                $this->builder->getLogger()->warning(\sprintf('Asset "%s" skipped: cache content file is unavailable.', $this->data['path']));

                return;
            }
        }

        $this->builder->addToAssetsList($this->data['path']);
    }

    /**
     * Rebuilds a missing cache content file from the in-memory content when possible.
     */
    private function rebuildContentCacheFile(string $contentFile): bool
    {
        if (empty($this->data['content'])) {
            return false;
        }

        try {
            Util\File::getFS()->dumpFile($contentFile, $this->data['content']);
        } catch (\Exception $e) {
            $this->builder->getLogger()->warning(\sprintf('Unable to rebuild cache file for "%s": %s', $this->data['path'], $e->getMessage()));

            return false;
        }

        return Util\File::getFS()->exists($contentFile);
    }

    /**
     * Checks if the asset is missing.
     */
    public function isMissing(): bool
    {
        return $this->data['missing'];
    }

    /**
     * Add hash to the file name + cache.
     */
    public function fingerprint(): self
    {
        return $this->cached('fingerprint', fn (): self => $this->doFingerprint());
    }

    /**
     * Compiles a SCSS + cache.
     *
     * @throws RuntimeException
     */
    public function compile(): self
    {
        return $this->cached('compile', fn (): self => $this->doCompile());
    }

    /**
     * Minifying a CSS or a JS.
     */
    public function minify(): self
    {
        return $this->cached('minify', fn (): self => $this->doMinify());
    }

    /**
     * Runs an asset transformation through the shared cache layer.
     */
    private function cached(string $tag, callable $action): self
    {
        $this->cacheTags[$tag] = true;
        $cacheKey = $this->cache->createKey($this, tags: $this->cacheTags);
        if (!$this->cache->has($cacheKey)) {
            $action();
            $this->cache->set($cacheKey, $this->data, $this->config->get('cache.assets.ttl'));
        }
        $this->data = $this->cache->getWithoutContent($cacheKey);

        return $this;
    }

    /**
     * Returns the Data URL (encoded in Base64).
     *
     * @throws RuntimeException
     */
    public function dataurl(): string
    {
        if ($this->data['type'] == 'image' && !Image::isSVG($this)) {
            return Image::getDataUrl($this, (int) $this->config->get('assets.images.quality'));
        }

        return \sprintf('data:%s;base64,%s', $this->data['subtype'], base64_encode((string) $this->getContent()));
    }

    /**
     * Hashing content of an asset with the specified algo, sha384 by default.
     * Used for SRI (Subresource Integrity).
     *
     * @see https://developer.mozilla.org/fr/docs/Web/Security/Subresource_Integrity
     */
    public function integrity(string $algo = 'sha384'): string
    {
        return \sprintf('%s-%s', $algo, base64_encode(hash($algo, (string) $this->getContent(), true)));
    }

    /**
     * Resizes an image to the given width or/and height.
     *
     * - If only the width is specified, the height is calculated to preserve the aspect ratio
     * - If only the height is specified, the width is calculated to preserve the aspect ratio
     * - If both width and height are specified, the image is resized to fit within the given dimensions, image is cropped and centered if necessary
     * - If rmAnimation is true, any animation in the image (e.g., GIF) will be removed.
     *
     * @throws RuntimeException
     */
    public function resize(?int $width = null, ?int $height = null, bool $rmAnimation = false): self
    {
        $this->checkImage();

        // if no width and no height, return the original image
        if ($width === null && $height === null) {
            return $this;
        }

        // if equal with and height, return the original image
        if ($width == $this->data['width'] && $height == $this->data['height']) {
            return $this;
        }

        // if the image width or height is already smaller, return the original image
        if ($width !== null && $this->data['width'] <= $width && $height === null) {
            return $this;
        }
        if ($height !== null && $this->data['height'] <= $height && $width === null) {
            return $this;
        }

        $assetResized = clone $this;
        $assetResized->data['width'] = $width ?? $this->data['width'];
        $assetResized->data['height'] = $height ?? $this->data['height'];

        if ($this->isImageInCdn()) {
            if ($width === null) {
                $assetResized->data['width'] = round($this->data['width'] / ($this->data['height'] / $height));
            }
            if ($height === null) {
                $assetResized->data['height'] = round($this->data['height'] / ($this->data['width'] / $width));
            }

            return $assetResized; // returns asset with the new dimensions only: CDN do the rest of the job
        }

        $quality = (int) $this->config->get('assets.images.quality');

        $assetResized->cacheTags['quality'] = $quality;
        $assetResized->cacheTags['width'] = $width;
        $assetResized->cacheTags['height'] = $height;
        $cacheKey = $this->cache->createKey($assetResized, tags: $assetResized->cacheTags);
        if (!$this->cache->has($cacheKey)) {
            try {
                $assetResized->data['content'] = Image::resize($assetResized, $width, $height, $quality, $rmAnimation);
            } catch (RuntimeException $e) {
                // an ICO file can't always be resized (e.g.: 8 bits BMP icon without Imagick): returns the original
                if (!Image::isIco($this)) {
                    throw $e;
                }
                $this->builder->getLogger()->warning($e->getMessage());

                return $this;
            }
            $assetResized->data['path'] = '/' . Util::joinPath(
                (string) $this->config->get('assets.target'),
                self::IMAGE_THUMB,
                (string) $width . 'x' . (string) $height,
                $assetResized->data['path']
            );
            $assetResized->data['path'] = $this->deduplicateThumbPath($assetResized->data['path']);
            $assetResized->data['width'] = $assetResized->getWidth();
            $assetResized->data['height'] = $assetResized->getHeight();
            $assetResized->data['size'] = \strlen($assetResized->data['content']);
            // the hash identifies the resized content: avoids cache key collisions when transforming it again
            $assetResized->data['hash'] = hash('xxh128', $assetResized->data['content']);

            $this->cache->set($cacheKey, $assetResized->data, $this->config->get('cache.assets.ttl'));
            $this->builder->getLogger()->debug(\sprintf('Asset resized: "%s" (%sx%s)', $assetResized->data['path'], $width, $height));
        }
        $assetResized->data = $this->cache->getWithoutContent($cacheKey);

        return $assetResized;
    }

    /**
     * Creates a maskable image (with a padding = 20%).
     *
     * @throws RuntimeException
     */
    public function maskable(?int $padding = null): self
    {
        $this->checkImage();

        if ($padding === null) {
            $padding = 20; // default padding
        }

        $assetMaskable = clone $this;

        $quality = (int) $this->config->get('assets.images.quality');

        $assetMaskable->cacheTags['maskable'] = true;
        $cacheKey = $this->cache->createKey($assetMaskable, tags: $assetMaskable->cacheTags);
        if (!$this->cache->has($cacheKey)) {
            $assetMaskable->data['content'] = Image::maskable($assetMaskable, $quality, $padding);
            $assetMaskable->data['path'] = '/' . Util::joinPath(
                (string) $this->config->get('assets.target'),
                'maskable',
                $assetMaskable->data['path']
            );
            $assetMaskable->data['size'] = \strlen($assetMaskable->data['content']);

            $this->cache->set($cacheKey, $assetMaskable->data, $this->config->get('cache.assets.ttl'));
            $this->builder->getLogger()->debug(\sprintf('Asset maskabled: "%s"', $assetMaskable->data['path']));
        }
        $assetMaskable->data = $this->cache->getWithoutContent($cacheKey);

        return $assetMaskable;
    }

    /**
     * Converts an image asset to $format format.
     *
     * @throws RuntimeException
     */
    public function convert(string $format, ?int $quality = null): self
    {
        if ($this->data['type'] != 'image') {
            throw new RuntimeException(\sprintf('Unable to convert "%s" (%s) to %s: not an image.', $this->data['path'], $this->data['type'], $format));
        }

        if ($quality === null) {
            $quality = (int) $this->config->get('assets.images.quality');
        }

        $asset = clone $this;
        $asset['ext'] = $format;
        $asset->data['subtype'] = "image/$format";

        if ($this->isImageInCdn()) {
            return $asset; // returns the asset with the new extension only: CDN do the rest of the job
        }

        $this->cacheTags['quality'] = $quality;
        if ($this->data['width']) {
            $this->cacheTags['width'] = $this->data['width'];
        }
        $cacheKey = $this->cache->createKey($asset, tags: $this->cacheTags);
        if (!$this->cache->has($cacheKey)) {
            $asset->data['content'] = Image::convert($asset, $format, $quality);
            $asset->data['path'] = preg_replace('/\.' . $this->data['ext'] . '$/m', ".$format", $this->data['path']);
            $asset->data['size'] = \strlen($asset->data['content']);
            $this->cache->set($cacheKey, $asset->data, $this->config->get('cache.assets.ttl'));
            $this->builder->getLogger()->debug(\sprintf('Asset converted: "%s" (%s -> %s)', $asset->data['path'], $this->data['ext'], $format));
        }
        $asset->data = $this->cache->getWithoutContent($cacheKey);

        return $asset;
    }

    /**
     * Converts an image asset to WebP format.
     *
     * @throws RuntimeException
     */
    public function webp(?int $quality = null): self
    {
        return $this->convert('webp', $quality);
    }

    /**
     * Converts an image asset to AVIF format.
     *
     * @throws RuntimeException
     */
    public function avif(?int $quality = null): self
    {
        return $this->convert('avif', $quality);
    }

    /**
     * Is the asset an image and is it in CDN?
     */
    public function isImageInCdn(): bool
    {
        if (
            $this->data['type'] != 'image'
            || !$this->config->isEnabled('assets.images.cdn')
            || $this->data['ext'] == 'ico'
            || (Image::isSVG($this) && !$this->config->isEnabled('assets.images.cdn.svg'))
        ) {
            return false;
        }
        // handle remote image?
        if ($this->data['url'] !== null && !$this->config->isEnabled('assets.images.cdn.remote')) {
            return false;
        }

        return true;
    }

    /**
     * Returns the width of an image/SVG or a video.
     *
     * @throws RuntimeException
     */
    public function getWidth(): ?int
    {
        switch ($this->data['type']) {
            case 'image':
                if (Image::isSVG($this) && false !== $svg = Image::getSvgAttributes($this)) {
                    return (int) $svg->width;
                }
                if (false === $size = $this->getImageSize()) {
                    throw new RuntimeException(\sprintf('Unable to get width of "%s".', $this->data['path']));
                }

                return $size[0];
            case 'video':
                return $this->getVideo()['width'];
        }

        return null;
    }

    /**
     * Returns the height of an image/SVG or a video.
     *
     * @throws RuntimeException
     */
    public function getHeight(): ?int
    {
        switch ($this->data['type']) {
            case 'image':
                if (Image::isSVG($this) && false !== $svg = Image::getSvgAttributes($this)) {
                    return (int) $svg->height;
                }
                if (false === $size = $this->getImageSize()) {
                    throw new RuntimeException(\sprintf('Unable to get height of "%s".', $this->data['path']));
                }

                return $size[1];
            case 'video':
                return $this->getVideo()['height'];
        }

        return null;
    }

    /**
     * Returns audio file infos:
     * - duration (in seconds.microseconds)
     * - bitrate (in bps)
     * - channel ('stereo', 'dual_mono', 'joint_stereo' or 'mono')
     *
     * @see https://github.com/wapmorgan/Mp3Info
     *
     * @return array{duration: float, bitrate: int, channel: string}
     */
    public function getAudio(): array
    {
        $audio = new Mp3Info($this->data['file']);

        return [
            'duration' => $audio->duration,
            'bitrate'  => $audio->bitRate,
            'channel'  => $audio->channel,
        ];
    }

    /**
     * Returns video file infos:
     * - duration (in seconds)
     * - width (in pixels)
     * - height (in pixels)
     *
     * @see https://github.com/JamesHeinrich/getID3
     *
     * @return array{duration: float, width: int, height: int}
     */
    public function getVideo(): array
    {
        if ($this->data['type'] !== 'video') {
            throw new RuntimeException(\sprintf('Unable to get video infos of "%s".', $this->data['path']));
        }

        $video = (new \getID3())->analyze($this->data['file']);

        return [
            'duration' => $video['playtime_seconds'],
            'width'    => $video['video']['resolution_x'],
            'height'   => $video['video']['resolution_y'],
        ];
    }

    /**
     * Builds a relative path from a URL.
     * Used for remote files.
     *
     * @deprecated Use Locator::buildPathFromUrl() instead.
     */
    public static function buildPathFromUrl(string $url): string
    {
        return Locator::buildPathFromUrl($url);
    }

    /**
     * Replaces some characters by '_'.
     *
     * @deprecated Use Locator::sanitize() instead.
     */
    public static function sanitize(string $string): string
    {
        return Locator::sanitize($string);
    }

    /**
     * Add hash to the file name.
     */
    protected function doFingerprint(): self
    {
        $hash = hash('xxh128', (string) $this->getContent());
        $this->data['path'] = preg_replace(
            '/\.' . $this->data['ext'] . '$/m',
            ".$hash." . $this->data['ext'],
            $this->data['path']
        );
        $this->builder->getLogger()->debug(\sprintf('Asset fingerprinted: "%s"', $this->data['path']));

        return $this;
    }

    /**
     * Compiles SCSS to CSS.
     */
    protected function doCompile(): self
    {
        $this->getContent();
        $this->data = (new AssetCompiler($this->builder))->compile($this->data);

        return $this;
    }

    /**
     * Minifies a CSS or JS asset.
     */
    protected function doMinify(): self
    {
        // compile SCSS files first
        if ($this->data['ext'] === 'scss') {
            $this->doCompile();
        }
        $this->getContent();
        $this->data = (new AssetOptimizer($this->builder))->minify($this->data);

        return $this;
    }

    /**
     * Checks that a file can be added to a bundle of the given extension and media type.
     * Stylesheets and scripts are checked by extension: their media type guessed from content is unreliable.
     *
     * @throws RuntimeException
     */
    private static function checkBundleType(string $file, string $type, string $bundleExt, string $bundleType): void
    {
        $family = self::getBundleFamily(Util\File::getExtension($file));
        $bundleFamily = self::getBundleFamily($bundleExt);
        if ($family !== null && $bundleFamily !== null) {
            if ($family !== $bundleFamily) {
                throw new RuntimeException(\sprintf('Asset bundle type error (%s != %s).', $family, $bundleFamily));
            }

            return;
        }
        if ($type != $bundleType) {
            throw new RuntimeException(\sprintf('Asset bundle type error (%s != %s).', $type, $bundleType));
        }
    }

    /**
     * Returns the bundle family of a file extension ("css" for stylesheets, "js" for scripts), or null.
     */
    private static function getBundleFamily(string $ext): ?string
    {
        return match ($ext) {
            'css', 'scss' => 'css',
            'js' => 'js',
            default => null,
        };
    }

    /**
     * Appends the content of a file to the given content.
     * In a bundle, files are separated by a line break (a file ending with a line comment
     * must not swallow the beginning of the next one), followed by a semicolon for JavaScript
     * (a file without final semicolon must not be continued by the next one),
     * and their source map comments are dropped (the source map of a file does not describe the bundle).
     */
    private static function appendFileContent(string $content, string $file, bool $bundle): string
    {
        $fileContent = (string) Util\File::fileGetContents($file);
        if (!$bundle) {
            return $content . $fileContent;
        }
        // removes "//# sourceMappingURL=…" (JavaScript) and "/*# sourceMappingURL=… */" (CSS) comments
        $fileContent = preg_replace(
            ['/^[ \t]*\/\/[#@][ \t]*sourceMappingURL=[^\r\n]*(\r?\n)?/m', '/\/\*[#@][ \t]*sourceMappingURL=[^*]*\*\/(\r?\n)?/'],
            '',
            $fileContent
        ) ?? $fileContent;
        if ($content !== '') {
            if (!str_ends_with($content, "\n")) {
                $content .= "\n";
            }
            if (Util\File::getExtension($file) === 'js') {
                $content .= ";\n";
            }
        }

        return $content . $fileContent;
    }

    /**
     * Optimizes an image file in-place.
     * Returns the new file size.
     */
    private function optimizeImage(string $filepath, string $path, int $quality): int
    {
        return (new AssetOptimizer($this->builder))->optimizeImage($filepath, $path, $quality);
    }

    /**
     * Returns image size informations.
     *
     * @see https://www.php.net/manual/function.getimagesize.php
     *
     * @return array{0: int, 1: int, 2?: int, 3?: string, mime?: string, channels?: int, bits?: int}|false
     *
     * @throws RuntimeException
     */
    private function getImageSize(): array|false
    {
        if (!$this->data['type'] == 'image') {
            return false;
        }

        try {
            // getimagesize() doesn't necessarily return the size of the largest icon of an ICO file
            if (Image::isIco($this)) {
                return Image::getIcoSize((string) $this->getContent());
            }
            if (false === $size = getimagesizefromstring((string) $this->getContent())) {
                return false;
            }
        } catch (\Exception $e) {
            throw new RuntimeException(\sprintf('Handling asset "%s" failed: "%s".', $this->data['path'], $e->getMessage()));
        }

        return $size;
    }

    /**
     * Builds CDN image URL.
     */
    private function buildImageCdnUrl(): string
    {
        return str_replace(
            [
                '%account%',
                '%image_url%',
                '%width%',
                '%quality%',
                '%format%',
            ],
            [
                (string) $this->config->get('assets.images.cdn.account'),
                ltrim($this->data['url'] ?? (string) new Url($this->builder, $this->data['path'], ['canonical' => $this->config->get('assets.images.cdn.canonical') ?? true]), '/'),
                (string) $this->data['width'],
                (string) (int) $this->config->get('assets.images.quality'),
                (string) $this->data['ext'],
            ],
            (string) $this->config->get('assets.images.cdn.url')
        );
    }

    /**
     * Checks if the asset is not missing and is typed as an image.
     *
     * @throws RuntimeException
     */
    private function checkImage(): void
    {
        if ($this->isMissing()) {
            throw new RuntimeException(\sprintf('Unable to resize "%s": file not found.', $this->data['path']));
        }
        if ($this->data['type'] != 'image') {
            throw new RuntimeException(\sprintf('Unable to resize "%s": not an image.', $this->data['path']));
        }
    }

    /**
     * Remove redondant '/thumbnails/<width(xheight)>/' in the path.
     *
     * A previous crop is kept as a sub-directory ('/thumbnails/<width>/<width>x<height>/'),
     * as the resulting image differs from a resize of the original.
     */
    private function deduplicateThumbPath(string $path): string
    {
        $pattern = '/(' . self::IMAGE_THUMB . '\/\d*x\d*\/)' . self::IMAGE_THUMB . '\/(?:(?:\d+x|x\d+)\/|(\d+x\d+\/))(.*)/i';

        if (null === $result = preg_replace($pattern, '$1$2$3', $path)) {
            return $path;
        }

        return $result;
    }
}
