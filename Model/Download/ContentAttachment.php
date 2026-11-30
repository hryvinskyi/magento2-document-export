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
use Magento\Framework\Session\Config\ConfigInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Framework\Stdlib\DateTime;

/**
 * A response whose body is bytes made in memory, sent as a private download
 *
 * The response carries the headers of a private download from the moment it is made, its length the length of the
 * bytes.
 */
class ContentAttachment extends Http
{
    /**
     * @param HttpRequest $request
     * @param CookieManagerInterface $cookieManager
     * @param CookieMetadataFactory $cookieMetadataFactory
     * @param Context $context
     * @param DateTime $dateTime
     * @param ConfigInterface $sessionConfig
     * @param PrivateDownloadHeaders $headers
     * @param string $content the body
     * @param string $downloadName the name the browser saves the body under
     * @param string $contentType the `Content-Type` header's value
     */
    public function __construct(
        HttpRequest $request,
        CookieManagerInterface $cookieManager,
        CookieMetadataFactory $cookieMetadataFactory,
        Context $context,
        DateTime $dateTime,
        ConfigInterface $sessionConfig,
        PrivateDownloadHeaders $headers,
        string $content,
        string $downloadName,
        string $contentType
    ) {
        parent::__construct($request, $cookieManager, $cookieMetadataFactory, $context, $dateTime, $sessionConfig);
        foreach ($headers->headers($downloadName, $contentType, strlen($content)) as $name => $value) {
            $this->setHeader($name, $value, true);
        }
        $this->setBody($content);
    }
}
