# Changelog

All notable changes to this project will be documented in this file.
## [2.7.7] — 2026-12-10

### Bug Fixes

- Make the durable power of attorney signer required again
- Restore changelog sections dropped by the v2.7.6 release

### Testing

- Reserve a random plate in the license plate reservation test

## [2.7.6] — 2026-12-09

### Bug Fixes

- Create missing releases for tags that already exist
- Make CI pass against every supported API version

### Features

- Add alternative signer to durable powers of attorney and legal person holders

### Miscellaneous

- Release v2.7.6

## [2.7.5] — 2026-12-04

### Features

- Add VEHICLE_REGISTRATION_DURABLE_POWER_OF_ATTORNEY_DOCUMENT_SIGNATURE_INITIALIZED event and related documentation

## [2.7.4] — 2026-11-27

### Features

- Add gender and delivery configurations to vehicle registration durable powers of attorney response

### Miscellaneous

- Release v2.7.4

## [2.7.3] — 2026-11-24

### Features

- Add industryCode to durable power of attorney and update related documentation

### Miscellaneous

- Release v2.7.3

## [2.7.2] — 2026-11-17

### Features

- Add integration and unit tests for vehicle registration durable powers of attorney

### Miscellaneous

- Release v2.7.2

## [2.7.1] — 2026-11-13

### Bug Fixes

- Restore import for VehicleRegistrationIdentityVerificationFailureReason in EnumValuesTest

### Features

- Add vehicle registration identity verification failure reasons and update related documentation
- Add vehicle registration identity verification failure reasons and update related documentation

### Miscellaneous

- Release v2.7.1

## [2.7.0] — 2026-11-10

### Features

- Add support for vehicle registration holders in API 2.7.0

### Miscellaneous

- Release v2.7.0

## [2.6.0] — 2026-11-06

### Features

- Add product and registration office DTOs and endpoints

### Miscellaneous

- Release v2.6.0

## [2.5.1] — 2026-10-13

### Bug Fixes

- Restore 2.4.0 as default API version; holder change (HA) requires API 2.5.0, RETAINMENT and no ZB II fields

### Miscellaneous

- Release v2.5.1

## [2.5.0] — 2026-10-13

### Features

- Add Dropshipping Webhooks API v3.3.0 specification

## [2.4.8] — 2026-09-18

### Miscellaneous

- Release v2.4.7

## [2.4.7] — 2026-09-18

### Features

- Add delivery configurations for vehicle registration documents

### Miscellaneous

- Replace hardcoded API host with placeholder

## [2.4.6] — 2026-09-07

### Features

- Add gksClientVersionNumber support

### Miscellaneous

- Release v2.4.6
- Bump version to 2.4.6

## [2.4.4] — 2026-08-11

### Features

- Add application file downloads to signature events

## [2.4.3] — 2026-08-11

### Features

- Validate service type code requirements

## [2.4.2] — 2026-08-11

### Features

- Add NZ validation for prior registration fields

### Miscellaneous

- Bump version to 2.4.2
- Configure VS Code color theme

## [2.4.1] — 2026-08-07

### Features

- Graduate vehicle registration to stable

## [2.4.0] — 2026-08-07

### Features

- Add file download support for vehicle registrations

## [2.3.24] — 2026-08-06

### Documentation

- Add dropshipping webhooks API v3.2.0 spec

### Features

- Add seven vehicle registration webhook events from spec 3.2.0
- Deprecate unused vehicle deregistration parameters

### Miscellaneous

- Bump version to 2.3.24
- Add code quality tooling and linting

### Refactoring

- Extract DTO hydration to Hydrator utility
- Improve type safety and static analysis strictness
- Extract API response handling to ResponseMapper

## [2.3.23] — 2026-08-05

### Features

- Verify webhook signatures at enqueue time

## [2.3.22] — 2026-07-31

### Bug Fixes

- Correct duplicate changelog entry

### Features

- Support license plate type in random strategy
- Make license plate assignment strategy object-based

## [2.3.20] — 2026-07-29

### Features

- Add beta vehicle registration feature

### Miscellaneous

- Release v2.3.20
- Bump version to 2.3.20

## [2.3.11] — 2026-07-22

### Miscellaneous

- Release v2.3.11
- Bump version to 2.3.11 and update VehicleDeregistrationRequest tests

## [2.3.10] — 2026-07-22

### Miscellaneous

- Release v2.3.10
- Bump version to 2.3.10 in composer.json

## [2.3.9] — 2026-04-29

### Miscellaneous

- Release v2.3.9

## [2.3.8] — 2026-04-23

### Features

- Enhance VehicleDeregistrationXkfzEvent with derived status and messages support
- Simplify webhook handling by utilizing DS for pipeline and dispatcher setup

## [2.3.7] — 2026-04-15

### Features

- Add examples for webhook processing, license plate reservation, and order creation

## [2.3.5] — 2026-04-14

### Features

- Add expiration time to certificate file in webhook event test
- Update vehicle deregistration API to include expiration time and improve documentation

## [2.3.2] — 2026-04-13

### Features

- Add vehicle deregistration file download functionality and update related event structures

## [2.3.1] — 2026-04-13

### Features

- Add Dropshipping Webhooks API documentation for versions 3.0.0 and 3.1.0
- Expand SDK features to include GKS configurations and vehicle deregistration endpoints

## [2.3.0] — 2026-04-12

### Features

- Add vehicle deregistration functionality and related DTOs

## [1.2.11] — 2026-03-17

### Features

- Add support for explicit and environment-based API versioning in DropshippingConfig

## [1.2.10] — 2026-02-28

### Features

- Add nullable string and integer validation methods; enhance validation in DTOs

## [1.2.6] — 2026-02-03

### Bug Fixes

- Format parameters in AvailabilityCheckRequestTest for better readability
- Update registrationOfficeServiceId in AvailabilityCheckRequest and LicensePlateReservationRequest tests

## [1.2.5] — 2026-02-03

### Bug Fixes

- Remove integration tests for PHP 8.2 from release workflow

## [1.2.4] — 2026-02-03

### Features

- Add built-in request/response debug logging functionality

## [1.2.3] — 2026-02-03

### Bug Fixes

- Remove integration tests from workflow
- Specify target SHA for release creation in workflow

### Features

- Add integration tests for PHP 8.2 and enhance getBaseUrl method to strip schemes and trailing slashes

### Miscellaneous

- Re-trigger release workflow for v1.2.3
- Trigger release workflow for v1.2.3

## [1.2.1] — 2026-02-03

### Features

- Enhance webhook event DTOs with detailed documentation and constructors

## [1.1.0] — 2026-01-31

### Features

- Add unit tests for Orders, Products, Shipments, Enums, Http, Security, Serialization, Support, and Webhook components

## [1.0.0] — 2026-01-31

### Features

- Add initial project files including README, .gitignore, and GitHub Actions workflow


