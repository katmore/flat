# Consumer impact

The package minimum is PHP 8.1; the test harness runs PHP 8.1.34.

## MOD-375 — Preserve positional data construction on PHP 8.1

- Before on PHP 8.0: constructor arguments followed child declarations, then
  parent declarations. PHP 8.1's changed object storage order silently assigned
  positional arguments to different fields.
- After: declaration order is reconstructed explicitly. Inherited defaults,
  overridden properties, ignored non-public slots, static exclusions and
  uninitialized properties retain the PHP 8.0 behavior.
- Search for subclasses of flat\\data constructed with positional arguments,
  including validation-factory pairs. No call-site change is required.

## MOD-377 — Native iteration and interface return types (Q67, Q68)

- Collection and its subclasses now implement IteratorAggregate rather than
  Iterator. Ordinary foreach still yields the same keys and stored data.
- Every getIterator(): Iterator call supplies an independent cursor over the
  membership and keys present at that call. Nested loops do not move one another
  or the collection's direct cursor. Replacing/adding members does not change
  an already supplied cursor's membership; member data objects retain identity.
- Direct next/current/key/rewind/valid/count methods keep their signatures and
  results. In particular next still returns a member wrapper, false or null.
- A function requiring Iterator can receive collection->getIterator(). A function
  that only needs foreach can declare Traversable. Existing Iterator type hints
  and checks against the collection itself must be reviewed. Search for collection
  subclasses, Iterator, getIterator, foreach loops and direct cursor mixing.
- tmpl\\data's ArrayAccess methods and both DOM iterator classes now declare
  native return types. Untyped subclass overrides become fatal declaration
  errors. Add matching or covariant return types before upgrading. See the
  [signature record](../notes/API-COMPARISON.md).
- The owner approved these breaks for v2.81.0. Future breaks increment the major
  again; a compatible PHP phase retains it.

The PHP 8.0 advisory exceptions are removed in MOD-386/387. Fresh PHP 8.1
consumer resolution and both committed lock audits are advisory-free.

## MOD-378 — Enforce the mapper's public-only reflection contract

- PHP 8.0 rejects protected reflection reads/visits with ReflectionException.
  PHP 8.1's default accessibility would silently allow them and invoke callbacks.
- The mapper now rejects them explicitly before access or callbacks. The
  existing public-only contract and protected-write option behavior remain.
- Search for non-public properties passed to mapper read/visit helpers,
  including ReflectionProperty objects made accessible by a caller. Public
  fields and supported write paths need no change.

## MOD-379 — Native MongoId serialization (Q71)

- The old adapter's MongoId caused a PHP 8.1 Serializable deprecation. A minimal
  vendored patch adds native hooks and a real JsonSerializable return type.
- Direct serialize/unserialize methods still exchange the 24-character ID;
  existing PHP C-format payloads remain readable. JSON/BSON values are unchanged.
- New PHP serialize() output uses O format and an identifier array. Deploy
  updated readers before introducing new writers; unpatched older readers do
  not understand the new representation. Review serialized sessions, queues,
  caches and stored MongoId payloads.
- Custom MongoId subclasses overriding jsonSerialize need a compatible return
  type. The framework still requires the adapter's 1.x library/extension APIs.

## MOD-380 — Escape PHP 8.1 reserved class names

- make_safe_classname now appends its existing underscore suffix to never and
  readonly, preserving input case. Their previous output could not declare a
  PHP 8.1 class. The contextual keyword enum remains a legal name and is unchanged.
- Search generated/persisted class names and make_safe_classname calls using
  these words. This extends the existing reserved-name protection.

## MOD-381 — Preserve general positional property mapping

- params_to_properties now preserves PHP 8.0 child-before-parent order and the
  calling class's property visibility on PHP 8.1. Inherited protected slots and
  ignored private slots keep their former positions; anonymous classes work too.
- A consumer-provided Traversable still determines its own mapping order.
  Named mapping and supported write options are unchanged.
- Search positional params_to_properties calls on inherited mapper classes.
  No call-site change is required; this prevents assigning values to wrong fields.

## MOD-382 — Safe forms and explicit PHP 8.1 HTML escaping

- Scalar display() with omitted/null options now prints plain content rather
  than throwing TypeError. HTML display of an unset value prints an empty string.
- Null form keys/values render empty. Labels and debug dumps escape supplied
  markup; values can no longer close a debug comment and insert page markup.
- Default-dependent scalar/form/asset/template HTML encoding now escapes both
  quote kinds and substitutes malformed UTF-8, matching PHP 8.1. Apostrophes
  become &#039;; invalid bytes become the replacement character.
- Search display(), form serialization, asset tags and template htmlescape
  output assertions or signatures based on their exact rendered bytes.

## MOD-383 — PHP 8.1 runtime and native PDO numbers

- Composer now requires PHP >=8.1.0. Test images, locks and the runtime guard
  agree on PHP 8.1.34. Consumers must update their PHP runtime/platform pins.
- PDO SQLite/MySQL numeric result columns follow the PHP 8.1 native policy:
  integers/floats are numbers; text and null retain their types. No implicit
  stringification is added by flat. Explicit ATTR_STRINGIFY_FETCHES=true
  remains available through connection options and is covered by real SQLite.
- Search strict comparisons with numeric strings, JSON encodings of result
  rows, and connection options. Bound input types are not changed by this step.

## MOD-384 — Native MongoDB driver minimum

- The package now explicitly requires ext-mongodb ^1.21.15, matching the
  newest stable 1.x driver used by the test harness and supported by the
  legacy adapter. Consumers must update their installed PHP extension.
- Search deployment images, PECL/package pins and Composer platform overrides
  for older ext-mongodb releases. Existing library/adapter APIs remain.

## MOD-386 — Patched AWS SDK minimum

- The package requires aws/aws-sdk-php ^3.401.5, replacing the vulnerable
  PHP 8.0-compatible SDK. Refresh consumer locks on PHP 8.1 or newer.
- The test stack also verifies Guzzle 8 and its current compatible dependency
  graph. Consumers using Guzzle directly should review their own constraints.
- Remove the two AWS advisory resolution exceptions from application config:
  PKSA-4t1p-xpk2-nsss and PKSA-dxyf-6n16-t87m. They are no longer needed.

## MOD-387 — Patched MongoDB library and exception-free resolution

- The package requires mongodb/mongodb ^1.21.6, retaining the adapter's 1.x
  API. Update consumer locks alongside the native driver requirement.
- Remove PKSA-y93m-jgy6-r9ns and PKSA-61k5-cqr9-b8b4 from application
  resolution exceptions. Together with MOD-386, all four PHP 8.0 exceptions
  are obsolete; fresh PHP 8.1 consumers resolve with default security policy.
- The SDK's required abandoned annotations package remains explicitly
  reported. [Audit details](../notes/DEPENDENCY-ALERTS.md).

## MOD-388 — Preserve all XML structural fields

- XML structure metadata previously retained only the last field at each
  object/array level. It now describes every field in input order. Actual
  data elements, scalar labels and empty-structure shapes retain their values.
- Search fx:meta=extxs:structure consumers and exact byte assertions, signatures
  or stored metadata snapshots. The corrected description contains more fields.

## MOD-392 — PHPUnit 10 for framework development

- Framework development now requires PHPUnit ^10.5.67 on PHP 8.1. Forks
  maintaining their own tests need static providers and PHPUnit 10 configuration.
- Dataset labels belong outside argument rows; review invalid named arguments.
  Private test helpers must avoid new final TestCase names such as output/size.
- The subprocess coverage helper uses CodeCoverage 10's native runner/data API.
  No test cases are removed; eleven diagnostic cases are added.

## MOD-395 — Positional order with a shadowed parent-private property

- When a parent declared a private property and a subclass redeclared the same
  name, PHP 8.1 builds before this change sent the third and later positional
  constructor arguments one slot early, so a parent field kept its default.
  PHP 8.0's order is restored: the shadowed private slot comes after all others.
- Search subclasses redeclaring a name that a flat parent holds as private, and
  constructed with positional arguments.

## MOD-409 — Subscription (ARB) API on the current Authorize.Net SDK

flat's method names, parameters and return values for subscriptions are
unchanged: `subscription::create/update_amount/update_paymethod/cancel/get_status/is_updatable/get_info`,
the value objects (`interval`, `schedule`, `order`, `billTo`, `shipTo`, `payment\*`,
`cache`) and the exceptions. What changed is what flat inherited from the SDK.

- `flat\cloud\authorize\AuthorizeNetARB` no longer extends `\AuthorizeNetARB`.
  Before, a subclass or `_prepare_AuthorizeNetRequest($client)` hook could use
  the SDK's `setSandbox()`, `setLogFile()`, `setRefId()`, `getPostString()`,
  `$VERIFY_PEER`, `LIVE_URL`/`SANDBOX_URL` and the `_sendRequest()`,
  `_handleResponse()`, `_getPostUrl()` and `_setPostString()` internals. None
  exists now; calling one is an Error, never silent. Use the constructor's
  third argument for the endpoint and `setHttpClient()` for transport settings
  such as a CA file.
- The client's own methods keep their names. `createSubscription($subscription)`,
  `updateSubscription($id, $subscription)`, `cancelSubscription($id)` and
  `getSubscriptionStatus($id)` now take and return the SDK's `net\authorize\api`
  objects, not `\AuthorizeNet_Subscription` and `\AuthorizeNetARB_Response`;
  `getSubscriptionList($searchType, $limit = 1000, $offset = 1)` replaces
  `getSubscriptionList(\AuthorizeNetGetSubscriptionList)`. An error answer is
  thrown as `response_error` by the client, so `isError()` no longer exists to
  call. A response object offers `getSubscriptionId()`, `getStatus()` (was
  `getSubscriptionStatus()`), `getTotalNumInResultSet()`, `getSubscriptionDetails()`
  and `getMessages()` in place of `getResultCode()`, `getMessageCode()`,
  `getMessageText()`, `xpath()` and the `$xml` property.
- `amount_Subscription`, `creditCard_Subscription` and `bankAccount_Subscription`
  keep their constructors but extend `ARBSubscriptionType`. The legacy public
  properties (`amount`, `name`, `creditCardCardNumber`, `creditCardExpirationDate`,
  `creditCardCardCode`, the `bankAccount*`, `interval*`, `order*`, `customer*`,
  `billTo*` and `shipTo*` properties, `startDate`, `totalOccurrences`,
  `trialOccurrences`, `trialAmount`, and `getXml()`) are gone; read
  `getAmount()`, `getPayment()->getCreditCard()->getCardNumber()` and the other
  SDK getters.
- The endpoint now follows the wrapper's `_get_end_point()`. Before, the
  subscription client ignored it and was in the sandbox unless the hook called
  `setSandbox(false)` or the constant `AUTHORIZENET_SANDBOX` was defined false.
  A wrapper whose `_get_end_point()` returns the sandbox for its own other uses
  but which went live through those two now goes to the sandbox. See Q79.
- `get_info()` still returns a `\stdClass` with the same field names, but its
  values are the SDK's typed values: `id`, `totalOccurrences`, `pastOccurrences`,
  `customerProfileId` and `customerPaymentProfileId` are integers and `amount` a
  float, where the XML gave strings (`"5.00"` is now `5.0`). Compare loosely or
  cast.
- `response_error::get_response()` now returns the response object for an error
  from a subscription call; it returned null before.
- With no usable reply (no answer, timeout, untrusted certificate, HTML or JSON
  that is not an Authorize.Net response) a subscription call still raises
  `no_response`, with the same message. It is raised by the client itself;
  `no_response::checked()` takes a legacy response object and the subscription
  path no longer calls it.
- The `composer.json` requirement is `authorizenet/authorizenet ^2.0`. A consumer
  that also requires `^1.9` can no longer resolve; the SDK's `\AuthorizeNet*`
  classes no longer exist.
- Search for: `AuthorizeNetARB`, `_get_ARB`, `_prepare_AuthorizeNetRequest`,
  `setSandbox`, `AUTHORIZENET_SANDBOX`, `AuthorizeNet_Subscription`,
  `AuthorizeNetARB_Response`, `AuthorizeNetGetSubscriptionList`, `isError()`,
  `getSubscriptionStatus()`, `->creditCardCardNumber`, `->intervalUnit`.

## MOD-410 — Customer classes no longer inherit from the SDK

flat's Authorize.Net customer support moved to SDK 2.0.4 (`net\authorize\api`); the legacy `AuthorizeNet*` classes
no longer exist. flat's own methods, parameters and return values are unchanged, except as listed.

- Removed: `flat\cloud\authorize\AuthorizeNetCIM` and with it every method it inherited from `\AuthorizeNetCIM`
  (`createCustomerProfile`, `getCustomerPaymentProfile`, `setSandbox`, `setRefId` and the rest), which returned
  `AuthorizeNetCIM_Response`. Use `net\authorize\api` or flat's `customer` methods. Search `AuthorizeNetCIM`.
- Removed hooks: `customer::_get_CIM()` and the consumer-defined `_prepare_AuthorizeNetRequest()` are never called.
  Requests now go to `_get_end_point()`. Before, the legacy client was in sandbox mode unless
  `_prepare_AuthorizeNetRequest()` called `setSandbox(false)`, whatever `_get_end_point()` said. A consumer that
  relied on that pairing must make `_get_end_point()` return the right environment
  (`ANetEnvironment::SANDBOX` or `PRODUCTION`). Search `_prepare_AuthorizeNetRequest`, `setSandbox`, `_get_CIM`.
- `profile_Customer`: no longer extends `\AuthorizeNetCustomer`; it keeps the same public properties
  (`merchantCustomerId`, `description`, `email`, `paymentProfiles`, `shipToList`, `customerProfileId`).
- `customer\transaction\authcapture\AuthorizeNetTransaction`, `authonly\AuthorizeNetTransaction` and their abstract
  parent no longer extend `\AuthorizeNetTransaction`. Lost inherited properties: `creditCardNumberMasked`,
  `bankRoutingNumberMasked`, `bankAccountNumberMasked`, `splitTenderId`, `approvalCode`, `transId`. The other twelve
  keep their names. New: `get_profile_transaction()`. Search those property names and `\AuthorizeNetTransaction`.
- `customer\transaction\response::load()` takes a `\net\authorize\api\contract\v1\TransactionResponseType`,
  not an `\AuthorizeNetAIM_Response`. `success` and `failure` expose the same public fields; `failure::$response_subcode`
  is always null (Q81). `reason_code` and `reason` come from the first error, else the first message, of the
  transaction response. A consumer subclass calling `_get_transactionResponse_field()` gets values for
  `response_code`, `authorization_code`, `response_reason_code`, `response_reason_text`, `avs_response`,
  `card_code_response`, `cavv_response`, `transaction_id`, `account_number` and `card_type`; other legacy names are null.
- `create_transaction()` raises `unexpected_response` if Authorize.Net says Ok but sends no transaction response; before,
  an empty direct response made it return null.
- A transaction field Authorize.Net does not define (in `tax`, `shipping`, `duty`, `order` or a line item) raises
  `bad_param` before any request; before, the gateway refused the request. A payment `billTo` no longer accepts
  `customerAddressId`, which Authorize.Net does not define for a billing address.
- `no_response` is raised from the customer methods for a reply that is not an Authorize.Net answer, as before.

## Authorize.Net: the rest of the port (MOD-412)

- `flat\cloud\authorize\no_response::checked()` is gone. It took an `\AuthorizeNetXMLResponse`, a class
  SDK 2.x deleted, so nothing could call it any more. The wording it carried now lives in
  `no_response::no_usable_reply()`, which both clients raise, so the message a consumer sees for an
  unusable reply is unchanged. Search `no_response::checked`.
- The `@deprecated since v1.73.1` notice is withdrawn from all 44 remaining classes under
  `flat\cloud\authorize`. It said every one of them would be removed in v2.X. They were ported instead,
  so a consumer suppressing or acting on that notice can stop. Search `@deprecated since v1.73.1`.
- Nothing else in this section changes behaviour: the apidump tool's discarded SDK notice and the
  `LegacyAuthorizeSdk` test helper were test-only and are deleted.

## MOD-421 — JShrink removed

`flat\vendor\tedious\JShrink\minifier` no longer exists. Nothing in flat called
it (`flat\deploy\minify` was removed earlier), so a consumer sees a change only
if it called the class directly. Search `JShrink` and `tedious`. To minify
JavaScript, require `tedivm/jshrink` (the folder's `tedious` spelling was
never the package's name) or another minifier.

Prior consumer migrations remain in the
[PHP 8.0 ledger](../../php-8.0/history/CONSUMER-IMPACT.md).

## MOD-418 — Optional integration packages

Applications that relied on Flat installing MongoDB must now require their
own packages. Search for MongoClient, MongoId, getMongoDBClient, get_collection,
the MongoDB CRUD driver and stored IDs. Install the relevant packages before
reading existing sessions. See [Optional integrations](../notes/OPTIONAL-INTEGRATIONS.md).

RabbitMQ and Yasumi remain opt-in. Search for rabbitmq, queue listeners and
dateQuery. Missing libraries now raise LogicException with an install command
instead of a missing-class error. Consumers using Doctrine annotations directly
should require it themselves. Authorize.Net 2.0.4 no longer needs it.
