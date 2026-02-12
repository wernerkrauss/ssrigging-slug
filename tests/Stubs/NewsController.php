<?php

namespace Nightjar\Slug\Tests\Stubs;

use Override;
use Nightjar\Slug\SlugHandler;
use SilverStripe\Dev\TestOnly;
use SilverStripe\Control\Controller;

class NewsController extends Controller implements TestOnly
{
    private static $extensions = [
        SlugHandler::class
    ];

    private static $url_segment = 'news';

    private static $slug_trails = [
        'stories' => 'Articles',
        'contributors' => 'Journalists',
    ];

    #[Override]
    public function getViewer($action)
    {
        return parent::getViewer($action);
    }

    #[Override]
    public function Link($action = null)
    {
        return 'news/';
    }
}
