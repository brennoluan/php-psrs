<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr13\Examples\LinkHeaderSerializer;
use Psr13\Implementations\GenericLinkProvider;
use Psr13\Implementations\Link;
use Psr17\Implementations\HttpFactory;

$page = 2;
$lastPage = 5;

$links = (new GenericLinkProvider())
    ->withLink(new Link('self', "/api/v1/articles?page={$page}"))
    ->withLink(new Link('first', '/api/v1/articles?page=1'))
    ->withLink(new Link('prev', '/api/v1/articles?page=' . ($page - 1)))
    ->withLink(new Link('next', '/api/v1/articles?page=' . ($page + 1)))
    ->withLink(new Link('last', "/api/v1/articles?page={$lastPage}"));

$serializer = new LinkHeaderSerializer();
$factory = new HttpFactory();

$response = $factory->createResponse(200)
    ->withHeader('Content-Type', 'application/hal+json')
    ->withHeader('Link', $serializer->toHttpHeader($links))
    ->withBody($factory->createStream(json_encode([
        'page' => $page,
        'total_pages' => $lastPage,
        '_links' => $serializer->toHalLinks($links),
    ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)));

echo 'HTTP ' . $response->getStatusCode() . PHP_EOL;
echo 'Header Link: ' . $response->getHeaderLine('Link') . PHP_EOL;
echo 'Body: ' . (string) $response->getBody() . PHP_EOL;
