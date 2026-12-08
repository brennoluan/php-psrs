<?php

declare(strict_types=1);

namespace Psr7\Implementations;

use InvalidArgumentException;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

/**
 * Implementação didática de UploadedFileInterface (PSR-7).
 */
final class UploadedFile implements UploadedFileInterface
{
    private bool $moved = false;

    public function __construct(
        private readonly StreamInterface $stream,
        private readonly ?int $size = null,
        private readonly int $error = UPLOAD_ERR_OK,
        private readonly ?string $clientFilename = null,
        private readonly ?string $clientMediaType = null,
    ) {
        if ($error < UPLOAD_ERR_OK || $error > UPLOAD_ERR_EXTENSION) {
            throw new InvalidArgumentException('Invalid upload error status.');
        }
    }

    public function getStream(): StreamInterface
    {
        if ($this->error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Cannot retrieve stream due to upload error.');
        }

        if ($this->moved) {
            throw new RuntimeException('Cannot retrieve stream after it has already been moved.');
        }

        return $this->stream;
    }

    public function moveTo(string $targetPath): void
    {
        if ($this->error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Cannot move file due to upload error.');
        }

        if ($this->moved) {
            throw new RuntimeException('File has already been moved.');
        }

        if ($targetPath === '') {
            throw new InvalidArgumentException('Target path must be a non-empty string.');
        }

        $stream = $this->getStream();
        if ($stream->isSeekable()) {
            $stream->rewind();
        }

        if (file_put_contents($targetPath, $stream->getContents()) === false) {
            throw new RuntimeException(sprintf('Unable to write uploaded file to "%s".', $targetPath));
        }

        $this->moved = true;
    }

    public function getSize(): ?int
    {
        return $this->size ?? $this->stream->getSize();
    }

    public function getError(): int
    {
        return $this->error;
    }

    public function getClientFilename(): ?string
    {
        return $this->clientFilename;
    }

    public function getClientMediaType(): ?string
    {
        return $this->clientMediaType;
    }
}
