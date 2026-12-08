<?php

declare(strict_types=1);

namespace Psr7\Tests;

use Nyholm\Psr7\Response as NyholmResponse;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UploadedFileInterface;
use Psr\Http\Message\UriInterface;
use Psr7\Examples\JsonResponseInspector;
use Psr7\Implementations\Request;
use Psr7\Implementations\Response;
use Psr7\Implementations\ServerRequest;
use Psr7\Implementations\Stream;
use Psr7\Implementations\UploadedFile;
use Psr7\Implementations\Uri;

final class Psr7HttpMessageTest extends TestCase
{
    public function testMessageHeadersAreCaseInsensitiveAndImmutable(): void
    {
        $request = new Request('GET', 'https://api.example.com:443/items?limit=10');

        self::assertInstanceOf(RequestInterface::class, $request);
        self::assertSame('api.example.com', $request->getHeaderLine('host'));
        self::assertSame('/items?limit=10', $request->getRequestTarget());

        $modified = $request->withHeader('X-Custom-Header', 'one')->withAddedHeader('x-custom-header', 'two');

        self::assertFalse($request->hasHeader('X-Custom-Header'));
        self::assertSame(['one', 'two'], $modified->getHeader('X-CUSTOM-HEADER'));
        self::assertSame('one, two', $modified->getHeaderLine('x-custom-header'));
        self::assertArrayHasKey('X-Custom-Header', $modified->getHeaders());
    }

    public function testUriHidesStandardPortsAndIsImmutable(): void
    {
        $uri = new Uri('https://user:pass@Example.COM:443/path?foo=bar#top');

        self::assertInstanceOf(UriInterface::class, $uri);
        self::assertSame('https', $uri->getScheme());
        self::assertSame('example.com', $uri->getHost());
        self::assertNull($uri->getPort());
        self::assertSame('https://user:pass@example.com/path?foo=bar#top', (string) $uri);

        $customPort = $uri->withPort(8443);
        self::assertNull($uri->getPort());
        self::assertSame(8443, $customPort->getPort());
        self::assertSame('user:pass@example.com:8443', $customPort->getAuthority());
    }

    public function testStreamSupportsSeekReadWriteAndDetach(): void
    {
        $stream = Stream::fromString('hello');

        self::assertInstanceOf(StreamInterface::class, $stream);
        self::assertSame(5, $stream->getSize());
        self::assertTrue($stream->isReadable());
        self::assertTrue($stream->isWritable());
        self::assertTrue($stream->isSeekable());

        $stream->seek(0, SEEK_END);
        $stream->write(' psr-7');
        self::assertSame('hello psr-7', (string) $stream);

        $resource = $stream->detach();
        self::assertIsResource($resource);
        fclose($resource);
        self::assertNull($stream->getSize());
    }

    public function testServerRequestAndUploadedFileWorkAccordingToContract(): void
    {
        $uploaded = new UploadedFile(
            Stream::fromString('file-body'),
            clientFilename: 'avatar.txt',
            clientMediaType: 'text/plain',
        );

        self::assertInstanceOf(UploadedFileInterface::class, $uploaded);
        self::assertSame(9, $uploaded->getSize());

        $serverRequest = (new ServerRequest('POST', 'https://example.com/upload?x=1'))
            ->withUploadedFiles(['avatar' => $uploaded])
            ->withAttribute('user_id', 77)
            ->withParsedBody(['title' => 'Profile']);

        self::assertInstanceOf(ServerRequestInterface::class, $serverRequest);
        self::assertSame(['x' => '1'], $serverRequest->getQueryParams());
        self::assertSame(77, $serverRequest->getAttribute('user_id'));
        self::assertSame(['title' => 'Profile'], $serverRequest->getParsedBody());
        self::assertSame('avatar.txt', $serverRequest->getUploadedFiles()['avatar']->getClientFilename());
    }

    public function testInspectorInteroperatesWithDidacticAndNyholmResponses(): void
    {
        $inspector = new JsonResponseInspector();

        $own = new Response(201, ['Content-Type' => 'application/json'], Stream::fromString('{"ok":true}'));
        $nyholm = new NyholmResponse(201, ['Content-Type' => 'application/json'], '{"ok":true}');

        self::assertInstanceOf(ResponseInterface::class, $own);
        self::assertSame($inspector->inspect($own), $inspector->inspect($nyholm));
    }
}
