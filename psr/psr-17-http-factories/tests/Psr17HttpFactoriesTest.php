<?php

declare(strict_types=1);

namespace Psr17\Tests;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ServerRequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UploadedFileFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use Psr17\Examples\JsonResponseBuilder;
use Psr17\Implementations\HttpFactory;

final class Psr17HttpFactoriesTest extends TestCase
{
    public function testHttpFactoryImplementsAllSixOfficialPsr17Interfaces(): void
    {
        $factory = new HttpFactory();

        self::assertInstanceOf(RequestFactoryInterface::class, $factory);
        self::assertInstanceOf(ResponseFactoryInterface::class, $factory);
        self::assertInstanceOf(ServerRequestFactoryInterface::class, $factory);
        self::assertInstanceOf(StreamFactoryInterface::class, $factory);
        self::assertInstanceOf(UploadedFileFactoryInterface::class, $factory);
        self::assertInstanceOf(UriFactoryInterface::class, $factory);

        $uri = $factory->createUri('https://example.org/test');
        $request = $factory->createRequest('POST', $uri);
        $serverRequest = $factory->createServerRequest('GET', $uri, ['REMOTE_ADDR' => '127.0.0.1']);
        $stream = $factory->createStream('payload');
        $uploaded = $factory->createUploadedFile($stream, clientFilename: 'doc.txt');
        $response = $factory->createResponse(202, 'Queued');

        self::assertSame('POST', $request->getMethod());
        self::assertSame('127.0.0.1', $serverRequest->getServerParams()['REMOTE_ADDR']);
        self::assertSame('payload', (string) $stream);
        self::assertSame('doc.txt', $uploaded->getClientFilename());
        self::assertSame(202, $response->getStatusCode());
        self::assertSame('Queued', $response->getReasonPhrase());
    }

    public function testCreateStreamFromFileAndResource(): void
    {
        $factory = new HttpFactory();
        $tmpFile = tempnam(sys_get_temp_dir(), 'psr17_');
        self::assertIsString($tmpFile);
        file_put_contents($tmpFile, 'file-stream-data');

        try {
            $stream = $factory->createStreamFromFile($tmpFile, 'r');
            self::assertSame('file-stream-data', (string) $stream);
            $stream->close();
        } finally {
            @unlink($tmpFile);
        }

        $res = fopen('php://temp', 'r+b');
        self::assertIsResource($res);
        fwrite($res, 'from-resource');
        rewind($res);

        $resStream = $factory->createStreamFromResource($res);
        self::assertSame('from-resource', (string) $resStream);
        $resStream->close();
    }

    public function testJsonResponseBuilderWorksIdenticallyWithDidacticAndNyholmFactories(): void
    {
        $ownFactory = new HttpFactory();
        $nyholmFactory = new Psr17Factory();

        $ownResponse = (new JsonResponseBuilder($ownFactory, $ownFactory))->json(['ok' => true], 201);
        $nyholmResponse = (new JsonResponseBuilder($nyholmFactory, $nyholmFactory))->json(['ok' => true], 201);

        self::assertSame($ownResponse->getStatusCode(), $nyholmResponse->getStatusCode());
        self::assertSame($ownResponse->getHeaderLine('Content-Type'), $nyholmResponse->getHeaderLine('Content-Type'));
        self::assertSame((string) $ownResponse->getBody(), (string) $nyholmResponse->getBody());
    }
}
