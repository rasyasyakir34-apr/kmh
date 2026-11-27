<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /** @var CLIRequest|IncomingRequest */
    protected $request;

    /**
     * Helpers yang otomatis dimuat di semua controller & view.
     * - url    : fungsi base_url(), site_url()
     * - form   : csrf_field(), set_value(), dll
     * - asset  : asset_url() (helper buatan kita)
     * - safety : sanitize_html() dll (anti-XSS & anti-judol)
     */
    protected $helpers = ['url', 'form', 'asset', 'safety'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // $this->session = service('session'); // kalau butuh session
    }
}
