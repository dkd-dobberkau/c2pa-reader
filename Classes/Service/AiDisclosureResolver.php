<?php

declare(strict_types=1);

namespace Dkd\C2paReader\Service;

use Dkd\C2paReader\Domain\AiDisclosure;
use TYPO3\CMS\Core\Resource\FileInterface;

/**
 * Decides whether an AI notice is shown for a file.
 *
 * Order: "AI-generated" from the Content Credentials (signed), then "AI-generated"
 * from the editors, then "AI involved" from the Content Credentials. An editor's
 * "AI-generated" says more than a manifest that leaves open whether the AI created
 * the content. tx_c2pareader_ai is only set when the signature is valid (see
 * CredentialReader). Works with File and FileReference: TYPO3 passes the metadata
 * through getProperty().
 */
final class AiDisclosureResolver
{
    public const FIELD_MANUAL = 'tx_c2pareader_ai_manual';

    public function resolve(FileInterface $file): ?AiDisclosure
    {
        $claim = $this->int($file, 'tx_c2pareader_ai');
        if ($claim === CredentialReader::AI_GENERATED) {
            return $this->fromCredentials($file, AiDisclosure::KIND_GENERATED);
        }
        if ($this->int($file, self::FIELD_MANUAL) === 1) {
            return new AiDisclosure(AiDisclosure::SOURCE_EDITOR);
        }
        if ($claim === CredentialReader::AI_INVOLVED) {
            return $this->fromCredentials($file, AiDisclosure::KIND_INVOLVED);
        }

        return null;
    }

    private function fromCredentials(FileInterface $file, string $kind): AiDisclosure
    {
        return new AiDisclosure(
            AiDisclosure::SOURCE_CREDENTIALS,
            (string)($this->property($file, 'tx_c2pareader_agents') ?? ''),
            $this->property($file, 'tx_c2pareader_status') === CredentialReader::STATUS_TRUSTED,
            $kind,
        );
    }

    private function int(FileInterface $file, string $field): int
    {
        return (int)($this->property($file, $field) ?? 0);
    }

    private function property(FileInterface $file, string $field): mixed
    {
        return $file->hasProperty($field) ? $file->getProperty($field) : null;
    }
}
