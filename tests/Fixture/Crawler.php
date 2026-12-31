<?php

namespace Pilipinews\Website\Cnn\Fixture;

use Pilipinews\Website\Cnn\Crawler as BaseCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends BaseCrawler
{
    /**
     * Returns the raw HTML of the specified link.
     *
     * @param string $link
     *
     * @return string
     */
    protected function request($link)
    {
        /** @var string */
        $html = file_get_contents(__DIR__ . '/Plates/index.html');

        return $html;
    }
}
