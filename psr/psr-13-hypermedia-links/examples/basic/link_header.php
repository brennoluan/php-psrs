<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr13\Examples\LinkHeaderSerializer;
use Psr13\Implementations\GenericLinkProvider;
use Psr13\Implementations\Link;

$provider = (new GenericLinkProvider())
    ->withLink((new Link('preload', '/assets/app.css'))->withAttribute('as', 'style'))
    ->withLink((new Link('canonical', 'https://php-standards.org/psr/13')));

$serializer = new LinkHeaderSerializer();

echo 'Link: ' . $serializer->toHttpHeader($provider) . PHP_EOL;
