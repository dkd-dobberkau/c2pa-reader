<?php

declare(strict_types=1);

namespace Dkd\C2paReader\Domain;

/**
 * An AI notice for a file: what is claimed, where the claim comes from and which
 * software is named.
 */
final readonly class AiDisclosure
{
    /** The signed manifest of the file says "AI-generated" (signature valid). */
    public const SOURCE_CREDENTIALS = 'credentials';
    /** An editor has marked the file as AI-generated. */
    public const SOURCE_EDITOR = 'editor';

    /** A trained model created the content. */
    public const KIND_GENERATED = 'generated';
    /** An AI system provided or changed the file; whether it created the content is open. */
    public const KIND_INVOLVED = 'involved';

    public function __construct(
        public string $source,
        public string $agents = '',
        /** The signer chains to an anchor of the trust lists (status "trusted"). */
        public bool $trustedSigner = false,
        public string $kind = self::KIND_GENERATED,
    ) {}

    public function isFromCredentials(): bool
    {
        return $this->source === self::SOURCE_CREDENTIALS;
    }

    public function isInvolvement(): bool
    {
        return $this->kind === self::KIND_INVOLVED;
    }
}
