<?php

namespace Pilipinews\Website\Cnn;

use Pilipinews\Common\Article;
use Pilipinews\Common\ScraperInterface;
use Pilipinews\Common\AbstractScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends AbstractScraper implements ScraperInterface
{
    /**
     * @var string[]
     */
    protected $removables = array('script', '.flourish-credit');

    /**
     * @var string[]
     */
    protected $reload = array(
        'Please click the source link below for more updates.',
        'Please refresh for updates.',
        'Please refresh the page for updates.',
        'Please refresh this page for updates.',
        'Refresh this page for more updates.',
    );

    /**
     * Returns the contents of an article.
     *
     * @param string $link
     *
     * @return \Pilipinews\Common\Article
     */
    public function scrape($link)
    {
        $this->load($link);

        $title = $this->getTitle('.title');

        $this->remove($this->removables);

        $needle = '.article-maincontent-p';

        $body = $this->getBody($needle);

        $body = $this->image($body);

        $body = $this->video($this->getTweet($body));

        $html = $this->toText($body, $this->reload);

        $search = '/pic.twitter.com\/(.*)- CNN/i';

        $replace = 'pic.twitter.com/$1 - CNN';

        /** @var string $html */
        $html = preg_replace($search, $replace, $html);

        return new Article($title, $html, $link);
    }

    /**
     * Converts image elements into a readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function image($dom)
    {
        $callback = function ($dom, $html)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            $base = 'https://cnnphilippines.com';

            /** @var string $link */
            $link = $dom->filter('img')->attr('src');

            if (strpos($link, 'http') !== 0)
            {
                $link = $base . $link;
            }

            $caption = $dom->filter('.picture-caption');

            if ($text = $caption->first()->text())
            {
                $text = ' - ' . $text;
            }

            return '<p>PHOTO: ' . $link . $text . '</p>';
        };

        $needle = '.img-container.picture';

        return $this->replace($dom, $needle, $callback);
    }

    /**
     * Converts video elements to readable string.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function video($dom)
    {
        $callback = function ($dom)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $dom */
            /** @var string $link */
            $link = $dom->attr('src');

            $embed = strpos($link, 'embed');

            $type = 'VIDEO';

            if ($embed !== false)
            {
                $type = 'EMBED';
            }

            $text = '<p>' . $type . ': ' . $link;

            return $text . '</p><br><br><br>';
        };

        $needle = 'p > iframe';

        return $this->replace($dom, $needle, $callback);
    }
}
