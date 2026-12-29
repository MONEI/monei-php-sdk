# Changelog

## [2.21.5](https://github.com/MONEI/monei-php-sdk/compare/2.21.4...2.21.5) (2026-12-29)


### Bug Fixes

* read a subscription that has allowed payment methods ([#51](https://github.com/MONEI/monei-php-sdk/issues/51)) ([2a89328](https://github.com/MONEI/monei-php-sdk/commit/2a893280b4ca40bcee750cc21feb0628dd5262d0))

## [2.21.4](https://github.com/MONEI/monei-php-sdk/compare/2.21.3...2.21.4) (2026-12-29)


### Bug Fixes

* read an API answer that has a value the SDK does not know ([#50](https://github.com/MONEI/monei-php-sdk/issues/50)) ([fae0bfc](https://github.com/MONEI/monei-php-sdk/commit/fae0bfc68665eb549911a4c46d114202aa7a05ce))

## [2.21.3](https://github.com/MONEI/monei-php-sdk/compare/2.21.2...2.21.3) (2026-12-28)


### Bug Fixes

* check the API key format ([#49](https://github.com/MONEI/monei-php-sdk/issues/49)) ([e9b729a](https://github.com/MONEI/monei-php-sdk/commit/e9b729afd554d7788461a0c41e4221308536d5e6))

## [2.21.2](https://github.com/MONEI/monei-php-sdk/compare/2.21.1...2.21.2) (2026-12-28)

## [2.21.1](https://github.com/MONEI/monei-php-sdk/compare/2.21.0...2.21.1) (2026-12-23)


### Bug Fixes

* limit how long a request waits for the MONEI API ([#46](https://github.com/MONEI/monei-php-sdk/issues/46)) ([c773633](https://github.com/MONEI/monei-php-sdk/commit/c7736338a90fb4118dd60a3e1966369bd4719b13))
* remove the demo store host list from Connect::callbackProblem ([#45](https://github.com/MONEI/monei-php-sdk/issues/45)) ([b451147](https://github.com/MONEI/monei-php-sdk/commit/b4511471def87303f96c39bafe7dfe69e89e177a))

# [2.21.0](https://github.com/MONEI/monei-php-sdk/compare/2.20.0...2.21.0) (2026-12-15)


### Features

* add the CURRENCY_SELECT next action type ([#44](https://github.com/MONEI/monei-php-sdk/issues/44)) ([6614be5](https://github.com/MONEI/monei-php-sdk/commit/6614be53c9b6d618c7e6a47ba96f7d1b34e89a5a))

# [2.20.0](https://github.com/MONEI/monei-php-sdk/compare/2.19.0...2.20.0) (2026-12-15)


### Features

* add retryAdvice and retryAfter to Payment ([#43](https://github.com/MONEI/monei-php-sdk/issues/43)) ([44bfa5e](https://github.com/MONEI/monei-php-sdk/commit/44bfa5edbfd459725abbe29107a4e0e88aa41aeb))

# [2.19.0](https://github.com/MONEI/monei-php-sdk/compare/2.18.3...2.19.0) (2026-12-02)


### Bug Fixes

* generate the UCP tokenize response model ([7c42774](https://github.com/MONEI/monei-php-sdk/commit/7c42774ae9afd469e45e2a0eb96f5ce823739012))


### Features

* add the Webhooks API ([527af5a](https://github.com/MONEI/monei-php-sdk/commit/527af5a5b41b9cda005b214b07ba60cfc5acb71d))

## [2.18.3](https://github.com/MONEI/monei-php-sdk/compare/2.18.2...2.18.3) (2026-11-27)


### Bug Fixes

* refuse a token answer with an empty key or keys and a refusal for one mode ([104fccf](https://github.com/MONEI/monei-php-sdk/commit/104fccfa875d1278e95987a67dd3c2da78cbb1fc))

## [2.18.2](https://github.com/MONEI/monei-php-sdk/compare/2.18.1...2.18.2) (2026-11-27)


### Bug Fixes

* use an exact list of demo store hosts ([4769901](https://github.com/MONEI/monei-php-sdk/commit/47699013960056f534173e944046782f7cef8ab0))


### Features

* accept MONEI demo stores in Connect::callbackProblem ([60edde9](https://github.com/MONEI/monei-php-sdk/commit/60edde93cc7dd8cd62316ed4d0ffc100a1ee5dd4))
* accept the Sylius demo store in Connect::callbackProblem ([76ba209](https://github.com/MONEI/monei-php-sdk/commit/76ba209f3182322fe59b3525879c1a0095465b07))

## [2.18.1](https://github.com/MONEI/monei-php-sdk/compare/2.18.0...2.18.1) (2026-11-27)

# [2.18.0](https://github.com/MONEI/monei-php-sdk/compare/2.17.0...2.18.0) (2026-11-26)


### Features

* add Medusa and Sylius Connect clients ([9402f3f](https://github.com/MONEI/monei-php-sdk/commit/9402f3f5e6db4b628375e6706b0fb1253cd132c3))

# [2.17.0](https://github.com/MONEI/monei-php-sdk/compare/2.16.0...2.17.0) (2026-11-24)


### Features

* add the Checkout Sessions API ([ad7aed4](https://github.com/MONEI/monei-php-sdk/commit/ad7aed4006d2871a0fb7c90a136972c5335b65e1))

# [2.16.0](https://github.com/MONEI/monei-php-sdk/compare/2.15.0...2.16.0) (2026-11-24)


### Bug Fixes

* address code review findings ([8fa32d7](https://github.com/MONEI/monei-php-sdk/commit/8fa32d74343db20d66e3ed9417878b47c0b36806))
* decode host escapes and refuse empty refusal codes ([33d5c27](https://github.com/MONEI/monei-php-sdk/commit/33d5c27542b86184ddd8fc3d91b3fd9a8a1f29a1))


### Features

* add the Connect with MONEI helpers for the shop plugins ([0793aae](https://github.com/MONEI/monei-php-sdk/commit/0793aae1cb9c31e72d5d9796e9afb37d15b3b2a0))

# [2.15.0](https://github.com/MONEI/monei-php-sdk/compare/2.14.0...2.15.0) (2026-11-16)


### Bug Fixes

* regenerate from the fixed spec ([043135f](https://github.com/MONEI/monei-php-sdk/commit/043135f75a7f516a34a7180266f7ec85b1752a7e))


### Features

* add the Products, Prices and Tax rates APIs ([151afcc](https://github.com/MONEI/monei-php-sdk/commit/151afcc4db272101a3ab5b94fd741834ca2394a0))

# [2.14.0](https://github.com/MONEI/monei-php-sdk/compare/2.13.0...2.14.0) (2026-11-16)


### Bug Fixes

* address code review findings ([f06160f](https://github.com/MONEI/monei-php-sdk/commit/f06160fc894b7f51951a4f7af88191fe51f61968))


### Features

* verify v2 webhook and callback signatures with a signing secret ([b6bc2d2](https://github.com/MONEI/monei-php-sdk/commit/b6bc2d2bdd65eba9aa438ae8e7e065b27bde09d5))

# [2.13.0](https://github.com/MONEI/monei-php-sdk/compare/2.12.1...2.13.0) (2026-10-02)


### Features

* add the Customers API and customerId fields ([cb26595](https://github.com/MONEI/monei-php-sdk/commit/cb26595232bac154c50f7a13db33f56ff476f9a7))

## [2.12.1](https://github.com/MONEI/monei-php-sdk/compare/2.12.0...2.12.1) (2026-09-29)


### Bug Fixes

* accept the INSTALLMENT_SELECT next action type ([#31](https://github.com/MONEI/monei-php-sdk/issues/31)) ([6fc93cd](https://github.com/MONEI/monei-php-sdk/commit/6fc93cdbf6fb60afe25504f16ceeed1832da748b))

# [2.12.0](https://github.com/MONEI/monei-php-sdk/compare/2.11.0...2.12.0) (2026-09-21)


### Bug Fixes

* bundle deprecation-contracts 2.5 for PHP 7.4 ([042c5c7](https://github.com/MONEI/monei-php-sdk/commit/042c5c7cbe3a9590f4c29a7bbfb493b247e9846c))
* bundle symfony/deprecation-contracts with the scoped Guzzle ([afd2d92](https://github.com/MONEI/monei-php-sdk/commit/afd2d92e53aaeed9a203c1a4f455ae8d49ae15cc))


### Features

* add subscription proration and the preview endpoint ([58782b0](https://github.com/MONEI/monei-php-sdk/commit/58782b0b2446194d79f5a55e9d46392a9368b836))
* regenerate from OpenAPI v1.12.2 ([e31cd0a](https://github.com/MONEI/monei-php-sdk/commit/e31cd0aa9172952b3290997e6ec19b265017cf64))

# [2.11.0](https://github.com/MONEI/monei-php-sdk/compare/2.10.5...2.11.0) (2026-07-02)


### Features

* add trialAmount and trialIntervalCount to subscriptions ([c5f201a](https://github.com/MONEI/monei-php-sdk/commit/c5f201a5b6068f37dcd2ed3e9aeefd50fe2b2d9c))

## [2.10.5](https://github.com/MONEI/monei-php-sdk/compare/2.10.4...2.10.5) (2026-05-26)


### Bug Fixes

* regenerate from openapi v1.9.0 ([b95476a](https://github.com/MONEI/monei-php-sdk/commit/b95476a0cbc3f5ebd633364b29ba65a57dd01844))

## [2.10.4](https://github.com/MONEI/monei-php-sdk/compare/2.10.3...2.10.4) (2026-03-30)


### Features

* expose POSAuthTokenApi on MoneiClient ([01c4cf8](https://github.com/MONEI/monei-php-sdk/commit/01c4cf81e6a5cb73c257115cac8ceb800ca2c27f))

## [2.10.3](https://github.com/MONEI/monei-php-sdk/compare/2.10.2...2.10.3) (2026-03-30)

## <small>2.10.2 (2026-01-21)</small>

* chore: update OpenAPI document version to 1.8.3 across all relevant files ([45c6c00](https://github.com/MONEI/monei-php-sdk/commit/45c6c00))

## <small>2.10.1 (2025-12-02)</small>

* chore: simplify after:bump hook in release-it configuration ([0df6b69](https://github.com/MONEI/monei-php-sdk/commit/0df6b69))
* chore: update build script to include generate step ([e089ed2](https://github.com/MONEI/monei-php-sdk/commit/e089ed2))
* chore: update release-it config and fix tests ([9e66ba5](https://github.com/MONEI/monei-php-sdk/commit/9e66ba5))

## 2.10.0 (2025-12-01)

* chore: add header-max-length rule to commitlint configuration ([2a52acc](https://github.com/MONEI/monei-php-sdk/commit/2a52acc))
* chore: release v2.9.0 ([be05252](https://github.com/MONEI/monei-php-sdk/commit/be05252))
* chore: update OpenAPI document version to 1.8.0 and add new models for Apple Pay certificate managem ([6ecef2c](https://github.com/MONEI/monei-php-sdk/commit/6ecef2c))
* chore: update OpenAPI document version to 1.8.0 and upgrade package manager to yarn@4.12.0 ([9ad9715](https://github.com/MONEI/monei-php-sdk/commit/9ad9715))
* chore: update release-it configuration and downgrade conventional-changelog version ([223cb6f](https://github.com/MONEI/monei-php-sdk/commit/223cb6f))
* chore: update release-it configuration to use object format for angular preset ([467aa66](https://github.com/MONEI/monei-php-sdk/commit/467aa66))
* feat: add ApplePayCertificateApi and tests ([ef153eb](https://github.com/MONEI/monei-php-sdk/commit/ef153eb))
* feat: add Bizum as a payment method to SubscriptionPaymentMethod interface ([33fc36d](https://github.com/MONEI/monei-php-sdk/commit/33fc36d))
* feat: add Bizum as a payment method to SubscriptionPaymentMethod interface ([afdf04c](https://github.com/MONEI/monei-php-sdk/commit/afdf04c))
* feat: add tests for ApplePayCertificateApi ([7774b15](https://github.com/MONEI/monei-php-sdk/commit/7774b15))
* feat: implement Apple Pay certificate management API ([cfd5ab5](https://github.com/MONEI/monei-php-sdk/commit/cfd5ab5))

## 2.9.0 (2025-11-11)

* feat: add Bizum as a payment method to SubscriptionPaymentMethod interface ([33fc36d](https://github.com/MONEI/monei-php-sdk/commit/33fc36d))
* feat: add Bizum as a payment method to SubscriptionPaymentMethod interface ([afdf04c](https://github.com/MONEI/monei-php-sdk/commit/afdf04c))

## <small>2.8.4 (2025-11-11)</small>

* chore: update subscription API to include allowed payment methods in requests and responses ([773eb3a](https://github.com/MONEI/monei-php-sdk/commit/773eb3a))
* chore: update subscription API to include allowed payment methods in requests and responses ([94cc3c4](https://github.com/MONEI/monei-php-sdk/commit/94cc3c4))

## <small>2.8.3 (2025-09-15)</small>

* chore: send PHP version in user agent ([7f58448](https://github.com/MONEI/monei-php-sdk/commit/7f58448))
* chore: update multiple model and API files for consistency and improvements ([27fa682](https://github.com/MONEI/monei-php-sdk/commit/27fa682))

## <small>2.8.2 (2025-08-27)</small>

* chore: update multiple model and API files for consistency and improvements ([38a15f5](https://github.com/MONEI/monei-php-sdk/commit/38a15f5))
* chore: update multiple model and API files for consistency and improvements ([0e4a30d](https://github.com/MONEI/monei-php-sdk/commit/0e4a30d))

## <small>2.8.1 (2025-08-26)</small>

* chore: update OpenAPI document version to 1.7.2 ([2df4c98](https://github.com/MONEI/monei-php-sdk/commit/2df4c98))
* chore: update OpenAPI document version to 1.7.2 ([c8e7256](https://github.com/MONEI/monei-php-sdk/commit/c8e7256))

## 2.8.0 (2025-08-21)

* chore: reduce GitHub Actions test matrix to speed up CI ([7668b65](https://github.com/MONEI/monei-php-sdk/commit/7668b65))
* fix: add scoped dependencies to require-dev ([cad414c](https://github.com/MONEI/monei-php-sdk/commit/cad414c))
* fix: rename test script to test-guzzle-compatibility.php ([435f46a](https://github.com/MONEI/monei-php-sdk/commit/435f46a))
* fix: resolve double namespace issue in API files ([46a3923](https://github.com/MONEI/monei-php-sdk/commit/46a3923))
* fix: update test-guzzle-coexistence.php to work in CI environment ([6cbf5fc](https://github.com/MONEI/monei-php-sdk/commit/6cbf5fc))
* fix: use PHPUnit 9 for PHP 7.4+ compatibility ([b65d1e6](https://github.com/MONEI/monei-php-sdk/commit/b65d1e6))
* test: add better error reporting to compatibility test script ([1f716b1](https://github.com/MONEI/monei-php-sdk/commit/1f716b1))
* feat: remove external Guzzle dependency ([85abab1](https://github.com/MONEI/monei-php-sdk/commit/85abab1))
* feat: scope Guzzle dependencies to avoid conflicts ([c743c89](https://github.com/MONEI/monei-php-sdk/commit/c743c89))
* feat: update dependencies and improve PHP-Scoper integration ([7d33953](https://github.com/MONEI/monei-php-sdk/commit/7d33953))

## 2.7.0 (2025-08-21)

* fix: update MoneiClient constructor to accept nullable Configuration parameter ([4b884e3](https://github.com/MONEI/monei-php-sdk/commit/4b884e3))
* chore: update PHP versions in GitHub Actions workflow to include 8.3 and 8.4 ([f2aebd1](https://github.com/MONEI/monei-php-sdk/commit/f2aebd1))
* refactor: regenerate SDK with OpenAPI Generator 7.14.0 ([33066b9](https://github.com/MONEI/monei-php-sdk/commit/33066b9))

## <small>2.6.18 (2025-07-02)</small>

* chore: clean up whitespace in MoneiClientUserAgentTest ([86246ea](https://github.com/MONEI/monei-php-sdk/commit/86246ea))
* chore: rename namespace in MoneiClientUserAgentTest to follow project structure ([c50ee2c](https://github.com/MONEI/monei-php-sdk/commit/c50ee2c))
* chore: reorder use statements and improve user agent condition in MoneiClient ([26e443f](https://github.com/MONEI/monei-php-sdk/commit/26e443f))
* chore: update MoneiClient to conditionally set default user agent and ensure test isolation ([d439c70](https://github.com/MONEI/monei-php-sdk/commit/d439c70))

## <small>2.6.17 (2025-06-01)</small>

* chore: downgrade guzzlehttp/guzzle version to ^7.0.0 in composer.json ([70c84ad](https://github.com/MONEI/monei-php-sdk/commit/70c84ad))

## <small>2.6.16 (2025-05-29)</small>

* chore: update OpenAPI document version to 1.7.0 across all relevant files ([3af8b62](https://github.com/MONEI/monei-php-sdk/commit/3af8b62))

## <small>2.6.15 (2025-05-28)</small>

* chore: add empty code blocks to setup and teardown methods in SubscriptionsApiTest ([51f7180](https://github.com/MONEI/monei-php-sdk/commit/51f7180))
* chore: update OpenAPI document version to 1.6.4 ([98481b4](https://github.com/MONEI/monei-php-sdk/commit/98481b4))

## <small>2.6.14 (2025-04-29)</small>

* chore: update OpenAPI document version to 1.6.1 ([3b9c845](https://github.com/MONEI/monei-php-sdk/commit/3b9c845))
* Fix. Bizum api initialization ([593e5ba](https://github.com/MONEI/monei-php-sdk/commit/593e5ba))
* Update MoneiClient.php ([d0b3b9f](https://github.com/MONEI/monei-php-sdk/commit/d0b3b9f))

## <small>2.6.13 (2025-03-14)</small>

* chore: implement missing test methods for model classes ([0e46f02](https://github.com/MONEI/monei-php-sdk/commit/0e46f02))
* chore: standardize test model files with empty setup and teardown methods ([868c1e0](https://github.com/MONEI/monei-php-sdk/commit/868c1e0))
* chore: update OpenAPI document version to 1.6.0 ([772fa1b](https://github.com/MONEI/monei-php-sdk/commit/772fa1b))
* chore: update package test files with package name correction ([fccdd49](https://github.com/MONEI/monei-php-sdk/commit/fccdd49))

## <small>2.6.12 (2025-03-11)</small>

* chore: update commitlint configuration to disable body line length limit ([857196e](https://github.com/MONEI/monei-php-sdk/commit/857196e))
* chore: update SDK to OpenAPI document version 1.5.8 ([b07c169](https://github.com/MONEI/monei-php-sdk/commit/b07c169))
* fix: update MONEI webhook signature verification method ([c6c8e21](https://github.com/MONEI/monei-php-sdk/commit/c6c8e21))

## <small>2.6.11 (2025-03-08)</small>

* chore: remove deprecated Apple Pay domain response models and update test files ([c6eaad0](https://github.com/MONEI/monei-php-sdk/commit/c6eaad0))
* docs: remove outdated MONEI webhooks documentation link ([03eac80](https://github.com/MONEI/monei-php-sdk/commit/03eac80))

## <small>2.6.10 (2025-03-07)</small>

* chore: downgrade OpenAPI generator version and update SDK ([6a4b6ff](https://github.com/MONEI/monei-php-sdk/commit/6a4b6ff))
* chore: migrate to ES modules and update commitlint config ([54add7e](https://github.com/MONEI/monei-php-sdk/commit/54add7e))

## <small>2.6.8 (2025-03-07)</small>

* refactor: optimize README imports and code examples ([531e7d7](https://github.com/MONEI/monei-php-sdk/commit/531e7d7))
* chore: add commitlint and conventional changelog configuration ([d37dc0a](https://github.com/MONEI/monei-php-sdk/commit/d37dc0a))

All notable changes to the MONEI PHP SDK will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

This changelog is automatically generated with [release-it](https://github.com/release-it/release-it)
and [@release-it/conventional-changelog](https://github.com/release-it/conventional-changelog).

## [Unreleased]

### Added
- Initial setup with conventional-changelog
