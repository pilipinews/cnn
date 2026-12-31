<?php

namespace Pilipinews\Website\Cnn;

use Pilipinews\Common\Parser;
use Pilipinews\Common\AbstractCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends AbstractCrawler
{
    /**
     * Returns an array of articles to scrape.
     *
     * @return string[]
     */
    public function crawl()
    {
        $base = 'https://cnnphilippines.com';

        $response = $this->request($base);

        $callback = function ($node) use ($base)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $node */
            $link = $node->filter('a')->attr('href');

            return $base . $link;
        };

        $dom = Parser::newDom($response);

        $news = $dom->filter('.cbwidget-list > li');

        $links = $news->each($callback);

        $news = $this->getLinks($links, '/news/');

        return array_reverse($news);
    }
}
