<?php

declare(strict_types=1);

namespace Dropshipping\DTO\Requests;

use Dropshipping\Exceptions\DropshippingException;
use Dropshipping\Support\Validator;

/**
 * A person who signs for a company in place of its legal representative.
 * Requires API 2.7.0.
 *
 * Accepted on a durable power of attorney
 * ({@see VehicleRegistrationDurablePowerOfAttorneyCreationRequest}) and on a
 * legal person vehicle holder whose data is sent with the registration
 * ({@see VehicleRegistrationLegalPersonProvidedPersonData}).
 *
 * The API only takes it from a dropshipping client that has
 * `vehicleRegistrationAlternativeSignerAllowed` switched on in the admin GUI
 * (off by default) and answers 400 otherwise. The SDK cannot see that setting.
 */
final readonly class VehicleRegistrationAlternativeSigner
{
    /**
     * @param string $firstName First name, 1–100 characters.
     * @param string $lastName  Last name, 1–100 characters.
     * @param string $email     Email address, 3–100 characters.
     *
     * @throws DropshippingException When a value violates the API constraints.
     */
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
    ) {
        Validator::requireStringLength($firstName, 'alternativeSigner.firstName', 1, 100);
        Validator::requireStringLength($lastName, 'alternativeSigner.lastName', 1, 100);
        Validator::requireStringLength($email, 'alternativeSigner.email', 3, 100);
        Validator::requireEmail($email, 'alternativeSigner.email');
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
        ];
    }
}
