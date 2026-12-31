<?php

namespace Pilipinews\Website\Cnn;

use Pilipinews\Website\Cnn\Fixture\Scraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ScraperTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Cnn\Fixture\Scraper
     */
    protected $self;

    /**
     * Initializes the scraper instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Scraper;
    }

    /**
     * @return void
     */
    public function test_passed_if_article_is_scraped()
    {
        $actual = $this->self->scrape('https://cnnphilippines.com/news/2020/01/01/hello-world.html')->getPost();

        $this->assertTrue(strpos($actual, 'HELLO WORLD') !== false);

        $this->assertTrue(strpos($actual, 'PHOTO: https://cnnphilippines.com/images/a.jpg - A caption') !== false);

        $this->assertTrue(strpos($actual, 'TWEET: tweet text') !== false);

        $this->assertTrue(strpos($actual, 'EMBED: https://www.youtube.com/embed/xyz') !== false);

        $this->assertTrue(strpos($actual, 'VIDEO: https://player.com/v/123') !== false);

        $this->assertTrue(strpos($actual, 'Body text.') !== false);
    }
}
