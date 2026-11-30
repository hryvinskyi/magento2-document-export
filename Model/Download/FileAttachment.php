<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Download;

use Magento\Framework\App\Http\Context;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\App\Response\Http;
use Magento\Framework\Filesystem\DriverInterface;
use Magento\Framework\Session\Config\ConfigInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Framework\Stdlib\DateTime;

/**
 * A response whose body is a file on the server, sent a megabyte at a time rather than read into memory
 *
 * A file a store exports grows with the data it holds, so it is never loaded whole. The response carries the
 * headers of a private download from the moment it is made: no browser or proxy keeps it, it is never sniffed as
 * another type, its length is the file's size, and its name is the safe disposition of the name given. A file that
 * cannot be opened when the body is sent fails the sending.
 */
class FileAttachment extends Http
{
    private const CHUNK_BYTES = 1048576;
    private const OUTPUT = 'php://output';

    /**
     * @param HttpRequest $request
     * @param CookieManagerInterface $cookieManager
     * @param CookieMetadataFactory $cookieMetadataFactory
     * @param Context $context
     * @param DateTime $dateTime
     * @param ConfigInterface $sessionConfig
     * @param DriverInterface $files reads the file and its size, and writes the output
     * @param PrivateDownloadHeaders $headers
     * @param string $path the file's absolute path
     * @param string $downloadName the name the browser saves the file under
     * @param string $contentType the `Content-Type` header's value
     * @throws \Magento\Framework\Exception\FileSystemException when the file's size cannot be read
     */
    public function __construct(
        HttpRequest $request,
        CookieManagerInterface $cookieManager,
        CookieMetadataFactory $cookieMetadataFactory,
        Context $context,
        DateTime $dateTime,
        ConfigInterface $sessionConfig,
        private readonly DriverInterface $files,
        PrivateDownloadHeaders $headers,
        private readonly string $path,
        string $downloadName,
        string $contentType
    ) {
        parent::__construct($request, $cookieManager, $cookieMetadataFactory, $context, $dateTime, $sessionConfig);
        $size = $files->stat($path)['size'] ?? null;
        foreach ($headers->headers($downloadName, $contentType, is_int($size) ? $size : null) as $name => $value) {
            $this->setHeader($name, $value, true);
        }
    }

    /**
     * Send the file as the body, once
     *
     * @return $this
     * @throws \Magento\Framework\Exception\FileSystemException when the file cannot be read or the output written
     */
    public function sendContent()
    {
        if ($this->contentSent()) {
            return $this;
        }
        $this->contentSent = true;
        $source = $this->files->fileOpen($this->path, 'rb');
        $target = $this->files->fileOpen(self::OUTPUT, 'wb');
        try {
            while (!$this->files->endOfFile($source)) {
                $this->files->fileWrite($target, $this->files->fileRead($source, self::CHUNK_BYTES));
            }
        } finally {
            $this->files->fileClose($target);
            $this->files->fileClose($source);
        }

        return $this;
    }
}
