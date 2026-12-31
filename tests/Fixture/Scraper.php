<?php

namespace Pilipinews\Website\Cnn\Fixture;

use Pilipinews\Common\Parser;
use Pilipinews\Website\Cnn\Scraper as BaseScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends BaseScraper
{
    /**
     * Initializes the crawler from a recorded fixture.
     *
     * @param string $link
     *
     * @return void
     */
    protected function load($link)
    {
        /** @var string */
        $html = file_get_contents(__DIR__ . '/Plates/article.html');

        $this->dom = Parser::newDom($html);
    }
}
