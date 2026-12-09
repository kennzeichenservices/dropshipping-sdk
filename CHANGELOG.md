# Changelog

All notable changes to this project will be documented in this file.
## [2.7.6] — 2026-12-09

### Bug Fixes

- Create missing releases for tags that already exist
- Make CI pass against every supported API version
- Restore import for VehicleRegistrationIdentityVerificationFailureReason in EnumValuesTest
- Restore 2.4.0 as default API version; holder change (HA) requires API 2.5.0, RETAINMENT and no ZB II fields
- Correct duplicate changelog entry
- Format parameters in AvailabilityCheckRequestTest for better readability
- Update registrationOfficeServiceId in AvailabilityCheckRequest and LicensePlateReservationRequest tests
- Remove integration tests for PHP 8.2 from release workflow
- Remove integration tests from workflow
- Specify target SHA for release creation in workflow

### Documentation

- Add dropshipping webhooks API v3.2.0 spec

### Features

- Add alternative signer to durable powers of attorney and legal person holders
- Add VEHICLE_REGISTRATION_DURABLE_POWER_OF_ATTORNEY_DOCUMENT_SIGNATURE_INITIALIZED event and related documentation
- Add gender and delivery configurations to vehicle registration durable powers of attorney response
- Add industryCode to durable power of attorney and update related documentation
- Add integration and unit tests for vehicle registration durable powers of attorney
- Add vehicle registration identity verification failure reasons and update related documentation
- Add vehicle registration identity verification failure reasons and update related documentation
- Add support for vehicle registration holders in API 2.7.0
- Add product and registration office DTOs and endpoints
- Add Dropshipping Webhooks API v3.3.0 specification
- Add delivery configurations for vehicle registration documents
- Add gksClientVersionNumber support
- Add application file downloads to signature events
- Validate service type code requirements
- Add NZ validation for prior registration fields
- Graduate vehicle registration to stable
- Add file download support for vehicle registrations
- Add seven vehicle registration webhook events from spec 3.2.0
- Deprecate unused vehicle deregistration parameters
- Verify webhook signatures at enqueue time
- Support license plate type in random strategy
- Make license plate assignment strategy object-based
- Add beta vehicle registration feature
- Enhance VehicleDeregistrationXkfzEvent with derived status and messages support
- Simplify webhook handling by utilizing DS for pipeline and dispatcher setup
- Add examples for webhook processing, license plate reservation, and order creation
- Add expiration time to certificate file in webhook event test
- Update vehicle deregistration API to include expiration time and improve documentation
- Add vehicle deregistration file download functionality and update related event structures
- Add Dropshipping Webhooks API documentation for versions 3.0.0 and 3.1.0
- Expand SDK features to include GKS configurations and vehicle deregistration endpoints
- Add vehicle deregistration functionality and related DTOs
- Add support for explicit and environment-based API versioning in DropshippingConfig
- Add nullable string and integer validation methods; enhance validation in DTOs
- Add built-in request/response debug logging functionality
- Add integration tests for PHP 8.2 and enhance getBaseUrl method to strip schemes and trailing slashes

### Miscellaneous

- Release v2.7.5
- Release v2.7.4
- Release v2.7.3
- Release v2.7.2
- Release v2.7.1
- Release v2.7.0
- Release v2.6.0
- Release v2.5.1
- Release v2.4.7
- Replace hardcoded API host with placeholder
- Release v2.4.6
- Bump version to 2.4.6
- Bump version to 2.4.2
- Configure VS Code color theme
- Bump version to 2.3.24
- Add code quality tooling and linting
- Release v2.3.20
- Bump version to 2.3.20
- Release v2.3.11
- Bump version to 2.3.11 and update VehicleDeregistrationRequest tests
- Release v2.3.10
- Bump version to 2.3.10 in composer.json
- Release v2.3.9
- Re-trigger release workflow for v1.2.3
- Trigger release workflow for v1.2.3

### Refactoring

- Extract DTO hydration to Hydrator utility
- Improve type safety and static analysis strictness
- Extract API response handling to ResponseMapper

## [1.2.1] — 2026-02-03

### Features

- Enhance webhook event DTOs with detailed documentation and constructors

## [1.1.0] — 2026-01-31

### Features

- Add unit tests for Orders, Products, Shipments, Enums, Http, Security, Serialization, Support, and Webhook components

## [1.0.0] — 2026-01-31

### Features

- Add initial project files including README, .gitignore, and GitHub Actions workflow


