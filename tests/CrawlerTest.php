<?php

namespace Pilipinews\Website\Cnn;

use Pilipinews\Website\Cnn\Fixture\Crawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class CrawlerTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Cnn\Fixture\Crawler
     */
    protected $self;

    /**
     * Initializes the crawler instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Crawler;
    }

    /**
     * @return void
     */
    public function test_passed_if_links_are_crawled()
    {
        $expect = array(
            'https://cnnphilippines.com/news/2',
            'https://cnnphilippines.com/news/1',
        );

        $actual = $this->self->crawl();

        $this->assertEquals($expect, $actual);
    }
}
