<?php

declare(strict_types=1);

namespace Dropshipping;

use Dropshipping\Async\{QueueWebhookDispatcher, WebhookWorker};
use Dropshipping\Contracts\WebhookQueueInterface;
use Dropshipping\DTO\Address;
use Dropshipping\DTO\EuroLicensePlateNumberComponents;
use Dropshipping\DTO\LicensePlateItemCustomization;
use Dropshipping\DTO\OrderItem;
use Dropshipping\DTO\Requests\AvailabilityCheckRequest;
use Dropshipping\DTO\Requests\EmissionStickerOrderRequest;
use Dropshipping\DTO\Requests\GksConfigurationCompany;
use Dropshipping\DTO\Requests\GksConfigurationWriteRequest;
use Dropshipping\DTO\Requests\LicensePlateReservationCustomization;
use Dropshipping\DTO\Requests\LicensePlateReservationRequest;
use Dropshipping\DTO\Requests\LicensePlateReservationVehicleHolder;
use Dropshipping\DTO\Requests\OrderCreationRequest;
use Dropshipping\DTO\Requests\ReshippedOrderRequest;
use Dropshipping\DTO\Requests\VehicleDeregistrationRequest;
use Dropshipping\DTO\Requests\VehicleDeregistrationVehicleHolder;
use Dropshipping\DTO\Requests\VehicleRegistrationAlternativeSigner;
use Dropshipping\DTO\Requests\VehicleRegistrationDurablePowerOfAttorneyCompany;
use Dropshipping\DTO\Requests\VehicleRegistrationDurablePowerOfAttorneyCompanyTaxDataInterface;
use Dropshipping\DTO\Requests\VehicleRegistrationDurablePowerOfAttorneyCreationRequest;
use Dropshipping\DTO\Requests\VehicleRegistrationDurablePowerOfAttorneyCustomsMajorCustomerTaxData;
use Dropshipping\DTO\Requests\VehicleRegistrationDurablePowerOfAttorneySepaDirectDebitMandateTaxData;
use Dropshipping\DTO\Requests\VehicleRegistrationDurablePowerOfAttorneySigner;
use Dropshipping\DTO\Requests\VehicleRegistrationLegalPersonDurablePowerOfAttorneyReferencePersonData;
use Dropshipping\DTO\Requests\VehicleRegistrationLegalPersonProvidedPersonData;
use Dropshipping\DTO\Requests\VehicleRegistrationLegalPersonVehicleHolder;
use Dropshipping\DTO\Requests\VehicleRegistrationNaturalPersonVehicleHolder;
use Dropshipping\DTO\Requests\VehicleRegistrationRequest;
use Dropshipping\DTO\Requests\VehicleRegistrationVehicleHolder;
use Dropshipping\DTO\Requests\VehicleRegistrationVehicleHolderInterface;
use Dropshipping\DTO\VehicleDeregistrationCustomization;
use Dropshipping\DTO\VehicleRegistrationCustomization;
use Dropshipping\DTO\VehicleRegistrationDeliveryConfigurationAddress;
use Dropshipping\DTO\VehicleRegistrationDeliveryConfigurationInterface;
use Dropshipping\DTO\VehicleRegistrationDeliveryConfigurationLegalPersonRecipient;
use Dropshipping\DTO\VehicleRegistrationDeliveryConfigurationNaturalPersonRecipient;
use Dropshipping\DTO\VehicleRegistrationDeliveryConfigurationRecipientInterface;
use Dropshipping\DTO\VehicleRegistrationDeliveryConfigurations;
use Dropshipping\DTO\VehicleRegistrationDeliveryToOwnerDeliveryConfiguration;
use Dropshipping\DTO\VehicleRegistrationDeliveryToThirdPartyDeliveryConfiguration;
use Dropshipping\DTO\VehicleRegistrationLicensePlateNumberAssignmentStrategyInterface;
use Dropshipping\DTO\VehicleRegistrationLicensePlateNumberAssignmentStrategyRandom;
use Dropshipping\DTO\VehicleRegistrationLicensePlateNumberAssignmentStrategyReservation;
use Dropshipping\DTO\VehicleRegistrationLicensePlateNumberAssignmentStrategyRetained;
use Dropshipping\DTO\VehicleRegistrationPickupByThirdPartyDeliveryConfiguration;
use Dropshipping\DTO\VehicleRegistrationPreviousLicensePlate;
use Dropshipping\Enums\Gender;
use Dropshipping\Enums\IdentityVerificationDocumentType;
use Dropshipping\Enums\LicensePlateType;
use Dropshipping\Enums\VehicleDeregistrationLicensePlateType;
use Dropshipping\Enums\VehicleDeregistrationVehicleType;
use Dropshipping\Enums\VehicleRegistrationLicensePlateType;
use Dropshipping\Enums\VehicleRegistrationServiceTypeCode;
use Dropshipping\Enums\VehicleRegistrationVehicleType;
use Dropshipping\Enums\VehicleType;
use Dropshipping\Security\WebhookSignatureVerifier;
use Dropshipping\Serialization\ArrayMapper;
use Dropshipping\Webhook\Middleware\{DeserializationMiddleware, PayloadValidationMiddleware, SignatureValidationMiddleware};
use Dropshipping\Webhook\{WebhookDispatcher, WebhookMessage, WebhookPipeline};

/**
 * Convenience facade providing static factory methods for all SDK request DTOs.
 *
 * Import this single class instead of individual DTO namespaces:
 *
 * ```php
 * use Dropshipping\DS;
 * use Dropshipping\Enums\Gender;
 *
 * $address  = DS::address(firstName: 'Max', ..., gender: Gender::Male);
 * $response = $client->orders->create(DS::order(...));
 * ```
 */
final class DS
{
    private function __construct()
    {
    }

    // -------------------------------------------------------------------------
    // Shared
    // -------------------------------------------------------------------------

    /**
     * Create an address DTO.
     */
    public static function address(
        string $firstName,
        string $lastName,
        Gender $gender,
        string $streetName,
        string $houseNumber,
        string $zipCode,
        string $cityName,
        string $countryCode,
    ): Address {
        return new Address(
            firstName: $firstName,
            lastName: $lastName,
            gender: $gender,
            streetName: $streetName,
            houseNumber: $houseNumber,
            zipCode: $zipCode,
            cityName: $cityName,
            countryCode: $countryCode,
        );
    }

    /**
     * Create Euro license plate number components (city / middle / end).
     */
    public static function plate(string $city, string $middle, string $end): EuroLicensePlateNumberComponents
    {
        return new EuroLicensePlateNumberComponents(city: $city, middle: $middle, end: $end);
    }

    // -------------------------------------------------------------------------
    // Orders
    // -------------------------------------------------------------------------

    /**
     * Create an order item with a license plate customization.
     */
    public static function orderItem(
        int $productVariantId,
        string $name,
        string $sku,
        int $quantity,
        EuroLicensePlateNumberComponents $plate,
        ?int $seasonStartMonth = null,
        ?int $seasonEndMonth = null,
    ): OrderItem {
        return new OrderItem(
            productVariantId: $productVariantId,
            name: $name,
            sku: $sku,
            quantity: $quantity,
            customization: new LicensePlateItemCustomization(
                licensePlateNumberComponents: $plate,
                seasonStartMonth: $seasonStartMonth,
                seasonEndMonth: $seasonEndMonth,
            ),
        );
    }

    /**
     * Create a standard order request.
     *
     * @param list<OrderItem> $items
     */
    public static function order(
        string $externalId,
        string $email,
        Address $deliveryAddress,
        Address $invoiceAddress,
        array $items,
        ?string $shipperName = null,
    ): OrderCreationRequest {
        return new OrderCreationRequest(
            externalId: $externalId,
            email: $email,
            deliveryAddress: $deliveryAddress,
            invoiceAddress: $invoiceAddress,
            items: $items,
            shipperName: $shipperName,
        );
    }

    /**
     * Create an emission sticker order request (multipart file upload).
     *
     * @param list<string> $filePaths Absolute paths to the files to upload.
     */
    public static function emissionStickerOrder(
        string $externalId,
        string $email,
        Address $deliveryAddress,
        Address $invoiceAddress,
        EuroLicensePlateNumberComponents $plate,
        bool $electric,
        string $emissionKeyNumber,
        array $filePaths,
        ?string $shipperName = null,
    ): EmissionStickerOrderRequest {
        return new EmissionStickerOrderRequest(
            externalId: $externalId,
            email: $email,
            deliveryAddress: $deliveryAddress,
            invoiceAddress: $invoiceAddress,
            licensePlateNumberComponents: $plate,
            electric: $electric,
            emissionKeyNumber: $emissionKeyNumber,
            filePaths: $filePaths,
            shipperName: $shipperName,
        );
    }

    /**
     * Create a reshipped order request for a returned delivery.
     */
    public static function reshippedOrder(
        string $externalId,
        int $returnedDeliveryId,
        Address $deliveryAddress,
        Address $invoiceAddress,
    ): ReshippedOrderRequest {
        return new ReshippedOrderRequest(
            externalId: $externalId,
            returnedDeliveryId: $returnedDeliveryId,
            deliveryAddress: $deliveryAddress,
            invoiceAddress: $invoiceAddress,
        );
    }

    // -------------------------------------------------------------------------
    // License plate availability
    // -------------------------------------------------------------------------

    /**
     * Create a license plate availability check request.
     */
    public static function availabilityCheck(
        int $registrationOfficeServiceId,
        string $city,
        string $middle,
        string $end,
        LicensePlateType $licensePlateType,
        VehicleType $vehicleType,
        ?int $seasonStartMonth = null,
        ?int $seasonEndMonth = null,
    ): AvailabilityCheckRequest {
        return new AvailabilityCheckRequest(
            registrationOfficeServiceId: $registrationOfficeServiceId,
            city: $city,
            middle: $middle,
            end: $end,
            licensePlateType: $licensePlateType,
            vehicleType: $vehicleType,
            seasonStartMonth: $seasonStartMonth,
            seasonEndMonth: $seasonEndMonth,
        );
    }

    // -------------------------------------------------------------------------
    // License plate reservation
    // -------------------------------------------------------------------------

    /**
     * Create a reservation customization DTO.
     */
    public static function reservationCustomization(
        int $registrationOfficeServiceId,
        LicensePlateType $licensePlateType,
        VehicleType $vehicleType,
        EuroLicensePlateNumberComponents $plate,
        ?int $seasonStartMonth = null,
        ?int $seasonEndMonth = null,
    ): LicensePlateReservationCustomization {
        return new LicensePlateReservationCustomization(
            registrationOfficeServiceId: $registrationOfficeServiceId,
            licensePlateType: $licensePlateType,
            vehicleType: $vehicleType,
            licensePlateNumberComponents: $plate,
            seasonStartMonth: $seasonStartMonth,
            seasonEndMonth: $seasonEndMonth,
        );
    }

    /**
     * Create a reservation vehicle holder DTO.
     */
    public static function reservationVehicleHolder(
        Address $address,
        ?string $birthDate = null,
        ?string $placeOfBirth = null,
    ): LicensePlateReservationVehicleHolder {
        return new LicensePlateReservationVehicleHolder(
            address: $address,
            birthDate: $birthDate,
            placeOfBirth: $placeOfBirth,
        );
    }

    /**
     * Create a license plate reservation request.
     */
    public static function licensePlateReservation(
        string $email,
        LicensePlateReservationCustomization $customization,
        LicensePlateReservationVehicleHolder $vehicleHolder,
        ?string $externalOrderId = null,
    ): LicensePlateReservationRequest {
        return new LicensePlateReservationRequest(
            email: $email,
            customization: $customization,
            vehicleHolder: $vehicleHolder,
            externalOrderId: $externalOrderId,
        );
    }

    // -------------------------------------------------------------------------
    // GKS configurations
    // -------------------------------------------------------------------------

    /**
     * Create a GKS company details DTO.
     */
    public static function gksCompany(
        string $name,
        string $streetName,
        string $houseNumber,
        string $zipCode,
        string $cityName,
        string $countryCode,
    ): GksConfigurationCompany {
        return new GksConfigurationCompany(
            name: $name,
            streetName: $streetName,
            houseNumber: $houseNumber,
            zipCode: $zipCode,
            cityName: $cityName,
            countryCode: $countryCode,
        );
    }

    /**
     * Create a GKS configuration write request (used for create and update).
     *
     * The GKS client version defaults to the one the API assumed before the field existed;
     * $client->gksConfigurations->getEnabledClientVersions() lists the values it accepts.
     */
    public static function gksConfiguration(
        string $name,
        string $kopaKey,
        string $username,
        string $password,
        string $publicKeyCertificate,
        string $privateKey,
        GksConfigurationCompany $company,
        string $gksClientVersionNumber = GksConfigurationWriteRequest::DEFAULT_CLIENT_VERSION_NUMBER,
    ): GksConfigurationWriteRequest {
        return new GksConfigurationWriteRequest(
            name: $name,
            kopaKey: $kopaKey,
            username: $username,
            password: $password,
            publicKeyCertificate: $publicKeyCertificate,
            privateKey: $privateKey,
            company: $company,
            gksClientVersionNumber: $gksClientVersionNumber,
        );
    }

    // -------------------------------------------------------------------------
    // Webhooks
    // -------------------------------------------------------------------------

    /**
     * Build the standard webhook processing pipeline.
     *
     * Wires up signature validation, payload validation, and deserialization
     * middleware in the correct order.
     *
     * @param string|null $signatureSecret       The webhook signature secret from the SDK config.
     *                                           Accepts null so {@see DropshippingConfig::getWebhookSignatureSecret()}
     *                                           can be passed straight through; an unset secret raises a
     *                                           descriptive WebhookException rather than a TypeError.
     * @param bool        $tolerateUnknownEvents When true, event types this SDK version does not know are
     *                                           delivered as {@see \Dropshipping\DTO\Webhooks\UnknownWebhookEvent}
     *                                           instead of throwing. Enable this to stay resilient when the
     *                                           API adds event types ahead of an SDK release.
     *
     * @throws \Dropshipping\Exceptions\WebhookException If no signature secret is configured.
     */
    public static function webhookPipeline(
        #[\SensitiveParameter]
        ?string $signatureSecret,
        bool $tolerateUnknownEvents = false,
    ): WebhookPipeline {
        $serializer = new ArrayMapper();

        return (new WebhookPipeline())
            ->pipe(new SignatureValidationMiddleware(new WebhookSignatureVerifier($signatureSecret ?? '')))
            ->pipe(new PayloadValidationMiddleware($serializer))
            ->pipe(new DeserializationMiddleware($serializer, $tolerateUnknownEvents));
    }

    /**
     * Create a webhook dispatcher backed by the given pipeline.
     */
    public static function webhookDispatcher(WebhookPipeline $pipeline): WebhookDispatcher
    {
        return new WebhookDispatcher($pipeline);
    }

    /**
     * Create a WebhookMessage from the current HTTP request.
     *
     * Reads the raw body from php://input and pulls signature, webhook ID,
     * and version from the expected server headers.
     */
    public static function incomingWebhook(): WebhookMessage
    {
        return new WebhookMessage(
            payload: file_get_contents('php://input') ?: '',
            signature: $_SERVER['HTTP_X_SIGNATURE'] ?? '',
            webhookId: (int) ($_SERVER['HTTP_X_WEBHOOK_ID'] ?? 0),
            webhookVersion: $_SERVER['HTTP_X_WEBHOOK_VERSION'] ?? '',
        );
    }

    /**
     * Create a queue-based async webhook dispatcher.
     *
     * The signature is verified before the message is enqueued, so a forged payload
     * never reaches the queue and the HTTP endpoint can answer 401 straight away.
     *
     * @param WebhookQueueInterface $queue           Queue implementation to push messages onto.
     * @param string|null           $signatureSecret The webhook signature secret from the SDK config.
     *
     * @throws \Dropshipping\Exceptions\WebhookException If no signature secret is configured.
     */
    public static function queueWebhookDispatcher(
        WebhookQueueInterface $queue,
        #[\SensitiveParameter]
        ?string $signatureSecret,
    ): QueueWebhookDispatcher {
        return new QueueWebhookDispatcher($queue, new WebhookSignatureVerifier($signatureSecret ?? ''));
    }

    /**
     * Create a webhook worker that processes messages from a queue.
     */
    public static function webhookWorker(WebhookQueueInterface $queue, WebhookDispatcher $dispatcher): WebhookWorker
    {
        return new WebhookWorker($queue, $dispatcher);
    }

    // -------------------------------------------------------------------------
    // Vehicle deregistrations
    // -------------------------------------------------------------------------

    /**
     * Create a vehicle deregistration customization DTO.
     *
     * @param VehicleDeregistrationLicensePlateType|null $licensePlateType        Deprecated, omit it.
     * @param string|null                                $vehicleRegistrationDate Deprecated, omit it.
     * @param int|null                                   $seasonStartMonth        Deprecated, omit it.
     * @param int|null                                   $seasonEndMonth          Deprecated, omit it.
     *
     * @see VehicleDeregistrationCustomization for why these four are deprecated.
     */
    public static function deregistrationCustomization(
        VehicleDeregistrationVehicleType $vehicleType,
        EuroLicensePlateNumberComponents $plate,
        bool $licensePlateReservationIncluded,
        string $vehicleIdentificationNumber,
        string $vehicleRegistrationCertificateSecurityCode,
        string $rearLicensePlateSecurityCode,
        ?string $frontLicensePlateSecurityCode = null,
        ?VehicleDeregistrationLicensePlateType $licensePlateType = null,
        ?string $vehicleRegistrationDate = null,
        ?int $seasonStartMonth = null,
        ?int $seasonEndMonth = null,
    ): VehicleDeregistrationCustomization {
        return new VehicleDeregistrationCustomization(
            vehicleType: $vehicleType,
            licensePlateType: $licensePlateType,
            licensePlateNumberComponents: $plate,
            licensePlateReservationIncluded: $licensePlateReservationIncluded,
            vehicleIdentificationNumber: $vehicleIdentificationNumber,
            vehicleRegistrationCertificateSecurityCode: $vehicleRegistrationCertificateSecurityCode,
            vehicleRegistrationDate: $vehicleRegistrationDate,
            rearLicensePlateSecurityCode: $rearLicensePlateSecurityCode,
            frontLicensePlateSecurityCode: $frontLicensePlateSecurityCode,
            seasonStartMonth: $seasonStartMonth,
            seasonEndMonth: $seasonEndMonth,
        );
    }

    /**
     * Create a vehicle deregistration request.
     *
     * The vehicle holder address is wrapped automatically — pass the Address directly.
     */
    public static function vehicleDeregistration(
        string $email,
        VehicleDeregistrationCustomization $customization,
        Address $vehicleHolderAddress,
        ?string $externalOrderId = null,
        ?string $gksConfigurationId = null,
        ?string $contractPartnerKopaKey = null,
    ): VehicleDeregistrationRequest {
        return new VehicleDeregistrationRequest(
            email: $email,
            customization: $customization,
            vehicleHolder: new VehicleDeregistrationVehicleHolder(address: $vehicleHolderAddress),
            externalOrderId: $externalOrderId,
            gksConfigurationId: $gksConfigurationId,
            contractPartnerKopaKey: $contractPartnerKopaKey,
        );
    }

    // -------------------------------------------------------------------------
    // Vehicle registrations
    // -------------------------------------------------------------------------

    /**
     * Create a license plate number assignment strategy letting the registration
     * office pick an arbitrary available number of the given plate type.
     */
    public static function randomLicensePlateNumber(
        VehicleRegistrationLicensePlateType $licensePlateType,
        ?int $seasonStartMonth = null,
        ?int $seasonEndMonth = null,
    ): VehicleRegistrationLicensePlateNumberAssignmentStrategyRandom {
        return new VehicleRegistrationLicensePlateNumberAssignmentStrategyRandom(
            licensePlateType: $licensePlateType,
            seasonStartMonth: $seasonStartMonth,
            seasonEndMonth: $seasonEndMonth,
        );
    }

    /**
     * Create a license plate number assignment strategy using a previously
     * reserved number.
     */
    public static function reservedLicensePlateNumber(
        EuroLicensePlateNumberComponents $plate,
        VehicleRegistrationLicensePlateType $licensePlateType,
        string $reservationPin,
        ?int $seasonStartMonth = null,
        ?int $seasonEndMonth = null,
    ): VehicleRegistrationLicensePlateNumberAssignmentStrategyReservation {
        return new VehicleRegistrationLicensePlateNumberAssignmentStrategyReservation(
            licensePlateNumberComponents: $plate,
            licensePlateType: $licensePlateType,
            reservationPin: $reservationPin,
            seasonStartMonth: $seasonStartMonth,
            seasonEndMonth: $seasonEndMonth,
        );
    }

    /**
     * Create a license plate number assignment strategy retaining the number of
     * the previous license plate.
     */
    public static function retainedLicensePlateNumber(): VehicleRegistrationLicensePlateNumberAssignmentStrategyRetained
    {
        return new VehicleRegistrationLicensePlateNumberAssignmentStrategyRetained();
    }

    /**
     * Create the previous license plate for a vehicle registration.
     */
    public static function previousLicensePlate(
        EuroLicensePlateNumberComponents $plate,
        VehicleRegistrationLicensePlateType $licensePlateType,
        ?int $seasonStartMonth = null,
        ?int $seasonEndMonth = null,
        ?string $frontLicensePlateSecurityCode = null,
        ?string $rearLicensePlateSecurityCode = null,
    ): VehicleRegistrationPreviousLicensePlate {
        return new VehicleRegistrationPreviousLicensePlate(
            licensePlateNumberComponents: $plate,
            licensePlateType: $licensePlateType,
            seasonStartMonth: $seasonStartMonth,
            seasonEndMonth: $seasonEndMonth,
            frontLicensePlateSecurityCode: $frontLicensePlateSecurityCode,
            rearLicensePlateSecurityCode: $rearLicensePlateSecurityCode,
        );
    }

    /**
     * Create an address a vehicle registration document is delivered to.
     *
     * Deliberately narrower than {@see self::address()}: the registration office
     * takes street, house number, postal code and city, and gets the name from
     * the recipient the address belongs to.
     */
    public static function registrationDeliveryAddress(
        string $streetName,
        string $houseNumber,
        string $zipCode,
        string $cityName,
    ): VehicleRegistrationDeliveryConfigurationAddress {
        return new VehicleRegistrationDeliveryConfigurationAddress(
            streetName: $streetName,
            houseNumber: $houseNumber,
            zipCode: $zipCode,
            cityName: $cityName,
        );
    }

    /**
     * Create a private individual as the recipient of a registration document.
     */
    public static function registrationDocumentPerson(
        VehicleRegistrationDeliveryConfigurationAddress $address,
        string $firstName,
        string $lastName,
        Gender $gender,
        string $birthDate,
    ): VehicleRegistrationDeliveryConfigurationNaturalPersonRecipient {
        return new VehicleRegistrationDeliveryConfigurationNaturalPersonRecipient(
            address: $address,
            firstName: $firstName,
            lastName: $lastName,
            gender: $gender,
            birthDate: $birthDate,
        );
    }

    /**
     * Create a company or other legal entity as the recipient of a registration
     * document.
     */
    public static function registrationDocumentCompany(
        VehicleRegistrationDeliveryConfigurationAddress $address,
        string $name,
    ): VehicleRegistrationDeliveryConfigurationLegalPersonRecipient {
        return new VehicleRegistrationDeliveryConfigurationLegalPersonRecipient(
            address: $address,
            name: $name,
        );
    }

    /**
     * Send a registration document to the vehicle holder — the default, needed
     * explicitly only for the document that keeps it while the other deviates.
     */
    public static function deliverToVehicleHolder(): VehicleRegistrationDeliveryToOwnerDeliveryConfiguration
    {
        return new VehicleRegistrationDeliveryToOwnerDeliveryConfiguration();
    }

    /**
     * Post a registration document to a third party at its own address.
     */
    public static function deliverToThirdParty(
        VehicleRegistrationDeliveryConfigurationRecipientInterface $recipient,
    ): VehicleRegistrationDeliveryToThirdPartyDeliveryConfiguration {
        return new VehicleRegistrationDeliveryToThirdPartyDeliveryConfiguration(recipient: $recipient);
    }

    /**
     * Leave a registration document at the registration office for a third party
     * to collect.
     */
    public static function pickupByThirdParty(
        VehicleRegistrationDeliveryConfigurationRecipientInterface $recipient,
    ): VehicleRegistrationPickupByThirdPartyDeliveryConfiguration {
        return new VehicleRegistrationPickupByThirdPartyDeliveryConfiguration(recipient: $recipient);
    }

    /**
     * Pair the delivery configurations of the two registration documents.
     *
     * The API requires both together, so pass {@see self::deliverToVehicleHolder()}
     * for the one that stays with the holder.
     */
    public static function registrationDeliveryConfigurations(
        VehicleRegistrationDeliveryConfigurationInterface $vehicleRegistrationCertificate,
        VehicleRegistrationDeliveryConfigurationInterface $vehicleTitle,
    ): VehicleRegistrationDeliveryConfigurations {
        return new VehicleRegistrationDeliveryConfigurations(
            vehicleRegistrationCertificate: $vehicleRegistrationCertificate,
            vehicleTitle: $vehicleTitle,
        );
    }

    /**
     * Create a vehicle registration customization DTO.
     *
     * The eVB number and ZB II security code are required for every service type
     * code but HA. $iban and $bic belong here only up to API 2.6.0; with a 2.7.0
     * vehicle holder pass null, the holder carries them. Which fields each code
     * requires or forbids is listed on {@see VehicleRegistrationCustomization}.
     */
    public static function registrationCustomization(
        VehicleRegistrationLicensePlateNumberAssignmentStrategyInterface $licensePlateNumberAssignmentStrategy,
        VehicleRegistrationServiceTypeCode $vehicleRegistrationServiceTypeCode,
        bool $deregistered,
        VehicleRegistrationVehicleType $vehicleType,
        ?string $electronicInsuranceConfirmationNumber,
        string $vehicleIdentificationNumber,
        ?string $vehicleTitleSecurityCode,
        ?string $iban,
        ?string $bic,
        ?string $vehicleRegistrationCertificateSecurityCode = null,
        ?string $vehicleTitleNumber = null,
        ?VehicleRegistrationPreviousLicensePlate $previousLicensePlate = null,
        ?VehicleRegistrationDeliveryConfigurations $deliveryConfigurations = null,
    ): VehicleRegistrationCustomization {
        return new VehicleRegistrationCustomization(
            licensePlateNumberAssignmentStrategy: $licensePlateNumberAssignmentStrategy,
            vehicleRegistrationServiceTypeCode: $vehicleRegistrationServiceTypeCode,
            deregistered: $deregistered,
            vehicleType: $vehicleType,
            electronicInsuranceConfirmationNumber: $electronicInsuranceConfirmationNumber,
            vehicleIdentificationNumber: $vehicleIdentificationNumber,
            vehicleTitleSecurityCode: $vehicleTitleSecurityCode,
            iban: $iban,
            bic: $bic,
            vehicleRegistrationCertificateSecurityCode: $vehicleRegistrationCertificateSecurityCode,
            vehicleTitleNumber: $vehicleTitleNumber,
            previousLicensePlate: $previousLicensePlate,
            deliveryConfigurations: $deliveryConfigurations,
        );
    }

    /**
     * Create a vehicle registration request for a natural person, in the payload
     * shape API versions up to 2.6.0 expect.
     *
     * The vehicle holder is wrapped automatically — pass the address and birth
     * details directly. The API requires both the place of birth and the birth date.
     *
     * $identityVerificationDocumentType is required by API 2.6.0 and unknown to
     * 2.4.0 and 2.5.0, so it stays optional here and is left out of the payload
     * when null. The IBAN and BIC go into the customization.
     *
     * $recycledVehicleRegistrationOrderId reuses the identity verification and
     * signed files of an earlier registration order, so the customer goes through
     * neither a second time. It needs API 2.6.0, and the referenced order has to
     * match this one in the ways {@see VehicleRegistrationRequest} lists.
     *
     * For API 2.7.0 use {@see self::vehicleRegistrationWithHolder()} with a
     * holder from {@see self::registrationNaturalPersonVehicleHolder()} or
     * {@see self::registrationLegalPersonVehicleHolder()}: 2.7.0 requires the
     * `vehicleHolder.type` discriminator and expects the identity document and
     * the IBAN on the holder, which the holder built here does not do.
     */
    public static function vehicleRegistration(
        string $email,
        VehicleRegistrationCustomization $customization,
        Address $vehicleHolderAddress,
        string $vehicleHolderPlaceOfBirth,
        string $vehicleHolderBirthDate,
        ?string $vehicleHolderBirthName = null,
        ?string $externalOrderId = null,
        ?string $gksConfigurationId = null,
        ?string $contractPartnerKopaKey = null,
        ?IdentityVerificationDocumentType $identityVerificationDocumentType = null,
        ?int $recycledVehicleRegistrationOrderId = null,
    ): VehicleRegistrationRequest {
        return new VehicleRegistrationRequest(
            email: $email,
            customization: $customization,
            vehicleHolder: new VehicleRegistrationVehicleHolder(
                address: $vehicleHolderAddress,
                placeOfBirth: $vehicleHolderPlaceOfBirth,
                birthDate: $vehicleHolderBirthDate,
                birthName: $vehicleHolderBirthName,
            ),
            externalOrderId: $externalOrderId,
            gksConfigurationId: $gksConfigurationId,
            contractPartnerKopaKey: $contractPartnerKopaKey,
            identityVerificationDocumentType: $identityVerificationDocumentType,
            recycledVehicleRegistrationOrderId: $recycledVehicleRegistrationOrderId,
        );
    }

    /**
     * Create a natural person vehicle holder for API 2.7.0.
     *
     * Besides the `type` discriminator, 2.7.0 moved the identity document and
     * the IBAN and BIC onto the holder. Leave them out of the request and the
     * customization then. $iban is required for every service type code but HA,
     * $bic only for an IBAN from Monaco, San Marino or Switzerland.
     */
    public static function registrationNaturalPersonVehicleHolder(
        Address $address,
        string $placeOfBirth,
        string $birthDate,
        IdentityVerificationDocumentType $identityVerificationDocumentType,
        ?string $birthName = null,
        ?string $iban = null,
        ?string $bic = null,
    ): VehicleRegistrationNaturalPersonVehicleHolder {
        return new VehicleRegistrationNaturalPersonVehicleHolder(
            address: $address,
            placeOfBirth: $placeOfBirth,
            birthDate: $birthDate,
            identityVerificationDocumentType: $identityVerificationDocumentType,
            birthName: $birthName,
            iban: $iban,
            bic: $bic,
        );
    }

    /**
     * Create a legal person (juristische Person) vehicle holder with its data
     * sent along. Requires API 2.7.0 and is not accepted for the service type
     * code HA.
     *
     * The address is the address of the company; its name fields name a contact
     * person and its companyName is not sent as the holder's name, so $name has
     * to carry it. $industryCode has to be a code from
     * {@see \Dropshipping\Endpoints\VehicleHolderIndustries\VehicleHolderIndustriesEndpoint::getAll()}.
     *
     * The vehicle tax is settled either by a SEPA mandate, with $iban and, for
     * an IBAN from Monaco, San Marino or Switzerland, $bic, or through the
     * customs administration with $customsMajorCustomerId. Exactly one of $iban
     * and $customsMajorCustomerId is required.
     *
     * $alternativeSigner names someone who signs in place of the legal
     * representative, see {@see self::alternativeSigner()}.
     */
    public static function registrationLegalPersonVehicleHolder(
        Address $address,
        string $name,
        string $industryCode,
        string $companyNumber,
        ?string $customsMajorCustomerId = null,
        ?string $iban = null,
        ?string $bic = null,
        ?VehicleRegistrationAlternativeSigner $alternativeSigner = null,
    ): VehicleRegistrationLegalPersonVehicleHolder {
        return new VehicleRegistrationLegalPersonVehicleHolder(
            personData: new VehicleRegistrationLegalPersonProvidedPersonData(
                address: $address,
                name: $name,
                industryCode: $industryCode,
                companyNumber: $companyNumber,
                customsMajorCustomerId: $customsMajorCustomerId,
                iban: $iban,
                bic: $bic,
                alternativeSigner: $alternativeSigner,
            ),
        );
    }

    /**
     * Create a legal person vehicle holder whose data the API takes from a
     * durable power of attorney. Requires API 2.7.0 and is not accepted for the
     * service type code HA.
     *
     * The power of attorney has to be COMPLETE, active and not expired, see
     * {@see \Dropshipping\DTO\Responses\VehicleRegistrationDurablePowerOfAttorney::isUsable()}.
     */
    public static function registrationLegalPersonVehicleHolderFromDurablePowerOfAttorney(
        string $durablePowerOfAttorneyId,
    ): VehicleRegistrationLegalPersonVehicleHolder {
        return new VehicleRegistrationLegalPersonVehicleHolder(
            personData: new VehicleRegistrationLegalPersonDurablePowerOfAttorneyReferencePersonData(
                durablePowerOfAttorneyId: $durablePowerOfAttorneyId,
            ),
        );
    }

    /**
     * Create a vehicle registration request for a holder built beforehand.
     *
     * The way to order a registration for a legal person, and the way to send
     * the holder shape API 2.7.0 requires. Which holder implementation
     * fits which API version is listed on
     * {@see VehicleRegistrationVehicleHolderInterface}.
     */
    public static function vehicleRegistrationWithHolder(
        string $email,
        VehicleRegistrationCustomization $customization,
        VehicleRegistrationVehicleHolderInterface $vehicleHolder,
        ?string $externalOrderId = null,
        ?string $gksConfigurationId = null,
        ?string $contractPartnerKopaKey = null,
        ?IdentityVerificationDocumentType $identityVerificationDocumentType = null,
        ?int $recycledVehicleRegistrationOrderId = null,
    ): VehicleRegistrationRequest {
        return new VehicleRegistrationRequest(
            email: $email,
            customization: $customization,
            vehicleHolder: $vehicleHolder,
            externalOrderId: $externalOrderId,
            gksConfigurationId: $gksConfigurationId,
            contractPartnerKopaKey: $contractPartnerKopaKey,
            identityVerificationDocumentType: $identityVerificationDocumentType,
            recycledVehicleRegistrationOrderId: $recycledVehicleRegistrationOrderId,
        );
    }

    // -------------------------------------------------------------------------
    // Durable powers of attorney
    // -------------------------------------------------------------------------

    /**
     * Tax data settling the motor vehicle tax by a SEPA direct debit mandate.
     *
     * The BIC is required only for an IBAN from Monaco, San Marino or Switzerland.
     */
    public static function durablePowerOfAttorneySepaTaxData(
        string $iban,
        ?string $bic = null,
    ): VehicleRegistrationDurablePowerOfAttorneySepaDirectDebitMandateTaxData {
        return new VehicleRegistrationDurablePowerOfAttorneySepaDirectDebitMandateTaxData(iban: $iban, bic: $bic);
    }

    /**
     * Tax data settling the motor vehicle tax through the customs administration,
     * with the major customer ID (Zoll-GK-Nr.) instead of a SEPA mandate.
     */
    public static function durablePowerOfAttorneyCustomsTaxData(
        string $customsMajorCustomerId,
    ): VehicleRegistrationDurablePowerOfAttorneyCustomsMajorCustomerTaxData {
        return new VehicleRegistrationDurablePowerOfAttorneyCustomsMajorCustomerTaxData(
            customsMajorCustomerId: $customsMajorCustomerId,
        );
    }

    /**
     * The company a durable power of attorney is issued for. $number is the
     * company register number, e.g. "HRB 123456". $industryCode has to be a code
     * from
     * {@see \Dropshipping\Endpoints\VehicleHolderIndustries\VehicleHolderIndustriesEndpoint::getAll()}.
     */
    public static function durablePowerOfAttorneyCompany(
        string $name,
        string $industryCode,
        string $streetName,
        string $houseNumber,
        string $zipCode,
        string $cityName,
        VehicleRegistrationDurablePowerOfAttorneyCompanyTaxDataInterface $taxData,
        ?string $number = null,
    ): VehicleRegistrationDurablePowerOfAttorneyCompany {
        return new VehicleRegistrationDurablePowerOfAttorneyCompany(
            name: $name,
            industryCode: $industryCode,
            streetName: $streetName,
            houseNumber: $houseNumber,
            zipCode: $zipCode,
            cityName: $cityName,
            taxData: $taxData,
            number: $number,
        );
    }

    /**
     * A person who signs for a company in place of its legal representative,
     * on a durable power of attorney or a legal person vehicle holder. Requires
     * API 2.7.0 and `vehicleRegistrationAlternativeSignerAllowed` switched on
     * for the client in the admin GUI, otherwise the API answers 400.
     */
    public static function alternativeSigner(
        string $firstName,
        string $lastName,
        string $email,
    ): VehicleRegistrationAlternativeSigner {
        return new VehicleRegistrationAlternativeSigner(
            firstName: $firstName,
            lastName: $lastName,
            email: $email,
        );
    }

    /**
     * Create a durable power of attorney request. Requires API 2.7.0.
     *
     * The signer gets the signing invitation by email. $expirationDate
     * (YYYY-MM-DD) may be at most one year from tomorrow; null lets the API set
     * exactly that. $deliveryConfigurations says where the registration documents
     * go; null has both delivered to the vehicle holder. $alternativeSigner names
     * someone who signs in place of the signer, see {@see self::alternativeSigner()}.
     */
    public static function durablePowerOfAttorney(
        VehicleRegistrationDurablePowerOfAttorneyCompany $company,
        string $signerFirstName,
        string $signerLastName,
        Gender $signerGender,
        string $signerEmail,
        ?string $expirationDate = null,
        ?VehicleRegistrationDeliveryConfigurations $deliveryConfigurations = null,
        ?VehicleRegistrationAlternativeSigner $alternativeSigner = null,
    ): VehicleRegistrationDurablePowerOfAttorneyCreationRequest {
        return new VehicleRegistrationDurablePowerOfAttorneyCreationRequest(
            company: $company,
            signer: new VehicleRegistrationDurablePowerOfAttorneySigner(
                firstName: $signerFirstName,
                lastName: $signerLastName,
                gender: $signerGender,
                email: $signerEmail,
            ),
            expirationDate: $expirationDate,
            deliveryConfigurations: $deliveryConfigurations,
            alternativeSigner: $alternativeSigner,
        );
    }
}
