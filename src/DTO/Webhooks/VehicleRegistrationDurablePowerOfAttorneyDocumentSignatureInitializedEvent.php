<?php

declare(strict_types=1);

namespace Dropshipping\DTO\Webhooks;

use Dropshipping\Enums\WebhookEventType;
use Dropshipping\Support\Hydrator;

/**
 * Webhook event fired once the backend knows the signing URL for a durable
 * power of attorney.
 *
 * Carries the URL the signer has to visit. Like the other durable power of
 * attorney events it carries no order.
 */
final readonly class VehicleRegistrationDurablePowerOfAttorneyDocumentSignatureInitializedEvent implements WebhookEventInterface
{
    private const CONTEXT = 'VehicleRegistrationDurablePowerOfAttorneyDocumentSignatureInitializedEvent';

    /**
     * @param string                                        $eventTime                  The ISO 8601 timestamp when the event occurred.
     * @param WebhookDurablePowerOfAttorney                 $durablePowerOfAttorney     The power of attorney being signed.
     * @param VehicleRegistrationIdentityVerificationVendor $identityVerificationVendor The vendor handling the signing. For now
     *                                                                                  always 2 (Yousign), the only vendor that
     *                                                                                  supports durable powers of attorney.
     * @param string                                        $documentSignatureUrl       Where to send the signer to sign.
     */
    public function __construct(
        public string $eventTime,
        public WebhookDurablePowerOfAttorney $durablePowerOfAttorney,
        public VehicleRegistrationIdentityVerificationVendor $identityVerificationVendor,
        public string $documentSignatureUrl,
    ) {
    }

    /**
     * {@inheritDoc}
     */
    public function getEventType(): WebhookEventType
    {
        return WebhookEventType::VehicleRegistrationDurablePowerOfAttorneyDocumentSignatureInitialized;
    }

    /**
     * {@inheritDoc}
     */
    public function getEventTime(): string
    {
        return $this->eventTime;
    }

    /**
     * Create an instance from a raw data array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            eventTime: Hydrator::requireString($data, 'eventTime', self::CONTEXT),
            durablePowerOfAttorney: WebhookDurablePowerOfAttorney::fromArray(
                Hydrator::requireArray($data, 'durablePowerOfAttorney', self::CONTEXT),
            ),
            identityVerificationVendor: VehicleRegistrationIdentityVerificationVendor::fromArray(
                Hydrator::requireArray($data, 'identityVerificationVendor', self::CONTEXT),
            ),
            documentSignatureUrl: Hydrator::requireString($data, 'documentSignatureUrl', self::CONTEXT),
        );
    }
}
