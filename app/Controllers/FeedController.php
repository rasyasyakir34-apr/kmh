<?php

namespace App\Controllers;

use App\Models\PostModel;
use CodeIgniter\I18n\Time;

/**
 * FeedController
 * Melayani RSS Feed dan Sitemap XML publik.
 * Route: GET /rss.xml | GET /sitemap.xml
 */
class FeedController extends BaseController
{
    private const TZ = 'Asia/Jakarta';

    /**
     * GET /rss.xml
     * RSS 2.0 feed 20 artikel terbaru.
     */
    public function rss()
    {
        $now  = Time::now(self::TZ)->toDateTimeString();
        $posts = (new PostModel())
            ->select('posts.*, categories.name AS category_name')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->where('posts.is_published', 1)
            ->groupStart()
                ->where('posts.published_at', null)
                ->orWhere('posts.published_at <=', $now)
            ->groupEnd()
            ->orderBy('posts.published_at', 'DESC')
            ->findAll(20);

        $xml = view('feed/rss', compact('posts'));

        return $this->response
            ->setHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
            ->setHeader('Cache-Control', 'public, max-age=3600')
            ->setBody($xml);
    }

    /**
     * GET /sitemap.xml
     * XML Sitemap semua artikel yang sudah publish.
     */
    public function sitemap()
    {
        $now  = Time::now(self::TZ)->toDateTimeString();
        $posts = (new PostModel())
            ->select('id, slug, updated_at, published_at')
            ->where('is_published', 1)
            ->groupStart()
                ->where('published_at', null)
                ->orWhere('published_at <=', $now)
            ->groupEnd()
            ->orderBy('updated_at', 'DESC')
            ->findAll(2000);

        $xml = view('feed/sitemap', compact('posts'));

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setHeader('Cache-Control', 'public, max-age=3600')
            ->setBody($xml);
    }
}
