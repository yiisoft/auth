# Yii Auth Change Log

## 3.3.3 under development

- no changes in this release.

## 3.3.2 December 15, 2026

- Chg #135: Replace Psalm with PHPStan (@dyaskur, @vjik)
- Enh #136: Add PHP 8.6 support (@dyaskur)

## 3.3.1 August 11, 2026

- Bug #124: Fix `HttpBasic` and `HttpBearer` to add `WWW-Authenticate` header instead of overwriting it (@vjik)
- Bug #128: Fix BC-breaking change in `Authentication` middleware constructor parameter type (@vjik)

## 3.3.0 August 06, 2026

- New #113: Split `AuthenticationMethodInterface` into focused authentication and challenge interfaces (@samdark, @vjik)
- Chg #104: Bump minimal PHP version to 8.1 (@vjik)
- Enh #104: Explicitly mark readonly properties (@vjik)
- Enh #105: Explicitly import classes and functions in "use" section (@mspirkov)
- Enh #107: Remove unnecessary files from Composer package (@mspirkov)
- Bug #116: Fix authentication scheme in `HttpBearer` challenge according to RFC 6750 (@samdark)
- Bug #123: Fix `HttpHeader` authentication to correctly handle header value `"0"` (@vjik)

## 3.2.1 December 17, 2025

- Enh #103: Add PHP 8.5 support (@vjik)

## 3.2.0 September 11, 2025

- Eng #100: Adapt summary data in debug collector (@rustamwin)
- New #97: Add HTTP cookie authentication method (@IbragimovDiyorbek)
- Chg #95, #99: Change PHP constraint in `composer.json` to `8.0 - 8.4` (@vjik)
- Enh #92: Use `SensitiveParameter` attribute to mark sensitive parameters (@ev-gor)
- Bug #99: Explicitly mark nullable parameters (@vjik)

## 3.1.1 May 06, 2024

- Enh #80: Add support for `psr/http-message` version `^2.0` (@vjik)

## 3.1.0 October 30, 2023

- New #66: Add debug collector for `yiisoft/yii-debug` (@xepozz)
- Chg #47: Update `yiisoft/http` dependency (@devanych)
- Chg #53, #76: Bump required PHP version to 8.0 (@rustamwin, @vjik)
- Enh #72: Add `Language` JetBrains attribute to `$pattern` property in `HttpHeader::withPattern()` that enables syntax
  highlighting for this property in PhpStorm (@vjik)
- Enh #74: Memoization for `WildcardPattern` in `Authentication` middleware (@viktorprogger)
- Bug #54: Add missed `psr/http-factory` dependency (@vjik)
- Bug #73, #75: Correctly processing non-ASCII paths in the `Authentication` middleware (@viktorprogger, @vjik)

## 3.0.1 February 10, 2021

- Chg: Update `yiisoft/strings` dependency (@samdark)

## 3.0.0 January 22, 2021

- Chg #39: `IdentityWithTokenRepositoryInterface` does not extend `IdentityRepositoryInterface` (@roxblnfk)

## 2.0.0 January 13, 2021

- Enh #36: Extract `IdentityRepositoryInterface::findIdentityByToken()` into `IdentityWithTokenRepositoryInterface`,
  make token type configurable (@armpogart, @roxblnfk)

## 1.0.2 September 1, 2020

- Use stable version of `yiisoft/http` (@samdark)

## 1.0.1 September 1, 2020

- Use stable version of `yiisoft/strings` (@samdark)

## 1.0.0 August 25, 2020

- Initial release.
