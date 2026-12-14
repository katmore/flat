# Test inventory

Every test in the `unit` suite, grouped by file. **Generated; do not edit by hand.**
Regenerate with `bin/test inventory [KNOWN-DEFECTS.md] > TEST-INVENTORY.md` (or
`docker/bin/test inventory ...` to run it in Docker), which lists the suite with
PHPUnit's `--list-tests-xml` and converts it with
`tests/tools/inventory.php`.

- 977 test methods in 113 files, running 1817 test cases.
- 154 methods use a data provider (one case per data set).
- 0 methods still assert defective behavior (`@group known-defect`); KD IDs are from `docs/modernization/php-8.1/active/KNOWN-DEFECTS.md`.
- Each entry is a test method with its line in the file; the method name is the test's claim.
- Groups `services`, `mongo` and `rabbitmq` mark tests that need those containers.

## Files

### `tests/Sandbox/AuthenticationTest.php` (3)

- `testInvalidCredentialsAreAnAuthorizeNetResponseError` (line 16): groups: sandbox, anet, services
- `testTheSandboxAccountAuthenticatesThroughTheCurrentApi` (line 29): groups: sandbox, anet, services
- `testTheCustomerWrapperTargetsTheSandboxOnly` (line 37): groups: sandbox, anet, services

### `tests/Sandbox/CustomerProfileTest.php` (3)

- `testInvalidCredentialsComeBackThroughTheWrapperAsAResponseError` (line 30): groups: sandbox, anet, services
- `testACustomerProfileCanBeCreatedReadAndUpdated` (line 41): groups: sandbox, anet, services
- `testAnUnknownCustomerProfileIsAResponseError` (line 58): groups: sandbox, anet, services

### `tests/Sandbox/PaymentMethodTest.php` (2)

- `testAPaymentMethodCanBeAddedChangedAndRemoved` (line 55): groups: sandbox, anet, services
- `testAnUnknownPaymentMethodIsAResponseError` (line 78): groups: sandbox, anet, services

### `tests/Sandbox/SubscriptionTest.php` (2)

- `testASubscriptionCanBeCreatedChangedAndCancelled` (line 71): groups: sandbox, anet, services
- `testAnUnknownSubscriptionIsAResponseError` (line 90): groups: sandbox, anet, services

### `tests/Sandbox/TransactionTest.php` (3)

- `testAnAuthorizationAndCaptureIsApproved` (line 54): groups: sandbox, anet, services
- `testAnAuthorizationOnlyIsApproved` (line 63): groups: sandbox, anet, services
- `testADeclinedTransactionIsAResponseError` (line 71): groups: sandbox, anet, services

### `tests/Unit/Api/ControllerTest.php` (16)

- `testMethodDispatchHeadTraceAndNoInterface` (line 35)
- `testUnsupportedMethodAnswersServerErrorThroughTheResponseHandler` (line 49)
- `testAnyInterfaceFallsBackToSpecificMethodOrUsesItsOwnResponse` (line 69)
- `testResponseHandlerCanObserveOrReplaceResponses` (line 81)
- `testConstructorMapsInputsAndInvokesSuccessAndAlwaysCallbacks` (line 90): 4 data-provider cases
- `testStringMethodConstructorAndDirectCallback` (line 99)
- `testResponseExceptionsFromHandlerReachConstructorErrorAndAlwaysCallbacks` (line 106)
- `testReturnedErrorResponseSuppliesItsOwnMetadata` (line 116)
- `testNonErrorFailureStatusUsesNullOptionalErrorMetadata` (line 123)
- `testOrdinaryHandledExceptionReturnsWithoutAnAlwaysResponse` (line 130)
- `testUnhandledConstructorExceptionPropagates` (line 136)
- `testInvalidResponseIsRejected` (line 141)
- `testRequestMethodGetterReturnsTheDispatchedMethod` (line 147)
- `testInvalidFallbackMethodIsRejected` (line 155)
- `testUnknownMethodIsRejected` (line 159)
- `testMissingMethodRaisesMissingMethod` (line 164)

### `tests/Unit/Api/ResponseTest.php` (15)

- `testSuccessAndExplicitStatusMapping` (line 35)
- `testErrorMessagesDataAndStatusCodes` (line 53): 6 data-provider cases
- `testNotFoundPreservesFalsyAndAlreadyMessagedPayloads` (line 69)
- `testBadRequestAddsMessageToArrayOrObjectWithoutOverwritingIt` (line 78)
- `testResponseExceptionsPreserveTheResponseAndStatus` (line 86)
- `testUnknownErrorWithoutClassCallerGetsGenericMessage` (line 97)
- `testUnknownErrorWithClassCallerNamesTheCallingClass` (line 103)
- `testGeneratedMessagesNameTheClassThatCreatedTheResponse` (line 109)
- `testDefaultTraceOffsetNamesTheDirectCaller` (line 118)
- `testResponsesCreatedOutsideAnyClassNameNoCaller` (line 122)
- `testTraceOffsetLandingOnAFunctionNamesNoCaller` (line 128)
- `testMissingStatusReportsTheResponseAndInvalidValue` (line 139)
- `testHeadersExposeFieldAndValueAndReplaceDuplicateFields` (line 148)
- `testAnyMethodFallbackResourcesReturnTheirStatusAndMessage` (line 165)
- `testEmptyHeaderFieldThrowsItsDeclaredLegacyException` (line 175)

### `tests/Unit/Api/StatusTest.php` (4)

- `testConcreteStatusesProvideExpectedCodeAndMessage` (line 17): 10 data-provider cases
- `testCodeClassesAndNumericInputBoundaries` (line 33)
- `testFormattingUsesTheCodeClassMetadata` (line 46)
- `testUnknownCodeNumberFormatsAsAnEmptyString` (line 61)

### `tests/Unit/Asset/AssetTest.php` (31)

- `testAssetTagsEncodeQuotesAndReplaceInvalidUtf8` (line 72)
- `testSocialProfileAssetsResolveUserBasesAndIgnoreResources` (line 81)
- `testUrlsResourcesHashesAndInvocation` (line 95)
- `testExplicitHashesAndInlineScriptSource` (line 115)
- `testFilesystemPathsExistenceAndDataUris` (line 130)
- `testAbsoluteSystemPathsAreCanonicalized` (line 141)
- `testAHtmlCallbackAloneIsRegisteredAsOutput` (line 149)
- `testFilesystemPathFailures` (line 155): 5 data-provider cases
- `testLinkedTagsFileContentsAndDeprecatedAliases` (line 171)
- `testInvalidFileContentTypeIsRejected` (line 184)
- `testDirectoryFlagsRequireDirectoriesAndAcceptRealDirectories` (line 191)
- `testOverriddenSystemPathsAndReadFailuresRemainGuarded` (line 200): 2 data-provider cases
- `testAFileThatPassesTheChecksButCannotBeOpenedFailsClearly` (line 208)
- `testExplicitCssContentAndExtensionFallbackTags` (line 227)
- `testHtmlSpecialAcceptsImplicitPositionAndSingleItemsWithoutExecutingCycles` (line 232)
- `testUnsupportedContentRequestsFailClearly` (line 244)
- `testExplicitOutputAssetsResourcesAndCallbacksAreRegistered` (line 254)
- `testRegistrationsDeduplicateAndRespectResourceAndPositionFilters` (line 264)
- `testInvalidRegistrationPositionFails` (line 280): 2 data-provider cases
- `testDependenciesRunBeforeParentsAndAreOnlyEmittedOnce` (line 286)
- `testHtmlCallbacksAndArraysAreRegistered` (line 299)
- `testMultipleHtmlItemsPrintInOrderWithoutASelfDependency` (line 310)
- `testRegisteringOutputForAnExistingAssetKeepsTheFirstWithoutASelfDependency` (line 317)
- `testOutputAssetsGetAnOutputHashUnlessTheCallerChoosesOne` (line 325)
- `testDependencyGroupsWithoutUsableNestedDependenciesRegisterOnlyThemselves` (line 335)
- `testDependsTakesAnyNumberOfDependencies` (line 342)
- `testFileAssetHasNoInlineSourceToPrint` (line 351)
- `testInlineSourcePrintsWithoutAFilePath` (line 356)
- `testBuiltinDependenciesAreRegisteredOncePerAssetClass` (line 361)
- `testResolvedHandlerCanRewriteResources` (line 367)
- `testStringConversionReportsUrlFailureAsNotice` (line 374)

### `tests/Unit/Asset/CascadeTest.php` (4)

- `testFullAndAncestorCascadeClassesResolve` (line 31)
- `testControllerResolutionSubstitutesOnlyInstantiableClasses` (line 46)
- `testArrayDependencyGroupsPreserveTheirOrder` (line 57)
- `testNestedDependencyInputsAndParameterForms` (line 63)

### `tests/Unit/Asset/LegacyOptionsTest.php` (3)

- `testFlagsSupportListAndAssociativeForms` (line 12)
- `testFlagsAreOnlyReadFromAnArrayOfFlags` (line 22)
- `testOptionsReturnPresentValuesOrFallback` (line 30)

### `tests/Unit/Cloud/AuthorizeCustomerNoResponseTest.php` (4)

- `testNoUsableReplyRaisesNoResponseThatSaysWhatHappened` (line 15): 8 data-provider cases
- `testNoReplyIsNoResponseForEveryCall` (line 35)
- `testAnAuthorizeNetErrorIsStillAnAnswerNotNoResponse` (line 52)
- `testAReplyWithABomIsAnAnswer` (line 65)

### `tests/Unit/Cloud/AuthorizeCustomerTest.php` (18)

- `testRequestsCarryTheCredentialsAndGoToTheEndPointOfTheHandler` (line 23)
- `testGetMapsProfileAndMissingProfileReturnsNull` (line 32)
- `testProfileAliasDoesNotReplaceExplicitId` (line 45)
- `testProfileFieldsReachTheProfileObject` (line 53)
- `testProfileFieldsReachTheRequest` (line 65)
- `testCreateForwardsValidationMode` (line 75): 7 data-provider cases
- `testWithoutAPaymentTheValidationModeIsAlwaysNone` (line 85): 7 data-provider cases
- `testExplicitPaymentObjectIsPartOfTheProfile` (line 101)
- `testInvalidRequestsStopBeforeAnyRequestIsSent` (line 112): 20 data-provider cases
- `testCaptureOnlyIsGoneBecauseAuthorizeNetWithdrewIt` (line 123)
- `testUpdateAndDeleteForwardIds` (line 148): 2 data-provider cases
- `testGatewayRejectionBecomesResponseError` (line 163): 4 data-provider cases
- `testRetiredConvenienceOperationsFailClearlyWithoutCallingTheGateway` (line 182): 5 data-provider cases
- `testMissingPaymentIdDoesNotRaiseAnIndexZeroNotice` (line 204)
- `testPaymentMethodRejectionUsesExistingResponseError` (line 214): 2 data-provider cases
- `testTransactionSpecificationsNormalizeAndReachTheGateway` (line 234): 10 data-provider cases
- `testTransactionRejectionIsPropagatedBeforeDecoding` (line 258)
- `testAnApprovedAnswerWithoutATransactionResponseIsUnexpected` (line 264)

### `tests/Unit/Cloud/AuthorizeDataTest.php` (13)

- `testIntervalNormalizesScalarLengths` (line 15): 6 data-provider cases
- `testScheduleDefaultsAndScalarOccurrenceNormalization` (line 22): 6 data-provider cases
- `testNewScheduleUsesCurrentTimezoneAndInvalidTimezoneClearsDate` (line 31)
- `testStartDateIsNormalizedToIsoFormat` (line 41)
- `testValidTimezoneConversionUsesNativeDateTimeZone` (line 49)
- `testSubscriptionCacheRetainsMappedMetadata` (line 54)
- `testSubscriptionErrorsRetainTheirIdentifiers` (line 59)
- `testSubscriptionPaymentAdaptersCopyFieldsIntoSdkRequestObjects` (line 69)
- `testResponseSubclassCanSupplyStatusInteger` (line 103): 6 data-provider cases
- `testFailureDetailsComeFromSdkUnlessAlreadyProvided` (line 113)
- `testUnexpectedResponseRetainsOptionalDetails` (line 126)
- `testFactoryMapsActualSdkCodesToResponseKindsAndStatus` (line 134): 4 data-provider cases
- `testUnknownSdkResponseCodeStillReturnsNull` (line 146)

### `tests/Unit/Cloud/AuthorizeNoLegacySdkTest.php` (2)

- `testNoFileReachesForARemovedLegacySdkClass` (line 18)
- `testNoFileStillClaimsItIsDeprecatedAndDoomed` (line 43)

### `tests/Unit/Cloud/AuthorizePaymentMethodTest.php` (8)

- `testACardPaymentMethodBecomesTheRequestAuthorizeNetDefines` (line 52): 4 data-provider cases
- `testACustomerTypeIsSent` (line 68)
- `testBankAccountFieldsWithoutAWrapperAreRecognised` (line 75)
- `testABankAccountPaymentMethodBecomesBankAccountRequest` (line 82)
- `testUpdatingAPaymentMethodNamesTheMethodInsideThePaymentProfile` (line 93)
- `testAPaymentGivenToCreateAProfileIsPartOfTheProfile` (line 105)
- `testAPaymentIsRequired` (line 114)
- `testAnInvalidPaymentStopsBeforeAnyRequest` (line 124): 8 data-provider cases

### `tests/Unit/Cloud/AuthorizeSubscriptionSdkTest.php` (6)

- `testGetInfoReadsTheListResponseTheSdkParses` (line 59)
- `testASubscriptionMissingFromTheListIsNotFound` (line 73)
- `testEachCallSendsOnlyItsOwnData` (line 83)
- `testCreateSendsTheScheduleThePaymentAndTheOrder` (line 105)
- `testAnAuthorizeNetErrorIsAResponseErrorNotNoResponse` (line 129)
- `testNoUsableReplyRaisesNoResponseThatSaysWhatHappened` (line 140): 11 data-provider cases

### `tests/Unit/Cloud/AuthorizeSubscriptionTest.php` (19)

- `testNativeArbConstructionUsesTheApplicationPreparationHookAndCachesItsClient` (line 89)
- `testExistingSubscriptionOperationsRequireTheirIdentifier` (line 97): 5 data-provider cases
- `testUpdateAmountAndCancelPassValidatedIdentifiersToTheirClient` (line 103)
- `testRetiredGetTransactionFailsClearlyWithoutCallingTheGateway` (line 112)
- `testUpdateAmountRetainsItsExistingIntegerRestriction` (line 121): 2 data-provider cases
- `testStatusAndUpdatabilityUseTheExistingStatusMethod` (line 127): 3 data-provider cases
- `testGatewayRejectionsUseTheDeclaredResponseError` (line 135): 5 data-provider cases
- `testPaymentFormsProduceRealSdkSubscriptionObjects` (line 146): 6 data-provider cases
- `testInvalidPaymentShapesFailBeforeClientTransmission` (line 164): 4 data-provider cases
- `testCreateMapsItsFieldsAndReturnsTheSubscriptionId` (line 177)
- `testCreateRejectsMissingOrMalformedDocumentedFields` (line 189): 5 data-provider cases
- `testCreateAcceptsAnExistingScheduleObject` (line 200)
- `testInfoSurfacesAListRejectionAfterSuccessfulStatusLookup` (line 206)
- `testInfoStopsAfterFullPageExceedsDeclaredTotal` (line 211)
- `testInfoCircuitBreakerBoundsRepeatedFullPages` (line 217)
- `testInfoRequestsEachPageInTurn` (line 227)
- `testInfoFindsASubscriptionInActualXmlDetails` (line 237)
- `testInfoMissingTotalUsesUnexpectedResponseWithoutAnIndexZeroWarning` (line 243)
- `testInactiveInfoWithoutAMatchUsesNotFound` (line 248)

### `tests/Unit/Cloud/AuthorizeTest.php` (8)

- `testAuthenticationUsesSubclassCredentials` (line 45)
- `testSuccessfulResponseIsReturnedAndEndpointPassedToController` (line 53)
- `testRejectedResponseRetainsSdkMessages` (line 60)
- `testNullResponseBecomesResponseError` (line 74)
- `testResponseWithoutMessagesBecomesResponseError` (line 80)
- `testControllerExceptionIsSummarizedAndKeptAsPrevious` (line 87)
- `testResponseWithoutMessagesAndScalarErrors` (line 98)
- `testParameterErrorsExposeDetails` (line 115)

### `tests/Unit/Cloud/AuthorizeTransactionRequestTest.php` (5)

- `testEachKindBecomesTheRequestAuthorizeNetDefines` (line 39): 2 data-provider cases
- `testEveryFieldOfATransactionReachesTheRequest` (line 56)
- `testAFieldAuthorizeNetDoesNotDefineStopsBeforeAnyRequest` (line 83): 6 data-provider cases
- `testADeclinedAnswerIsAFailureWithItsReason` (line 95)
- `testTheKindIsCheckedByTheAdapterItself` (line 106)

### `tests/Unit/Cloud/AuthorizeTransactionTest.php` (6)

- `testTransactionKindsAreLoadableTypedData` (line 17): 2 data-provider cases
- `testLegacyClassNameHookStillUsesItsOriginalCustomerPrefix` (line 27)
- `testSdkAdaptersAcceptOnlyTheirMatchingType` (line 32): 2 data-provider cases
- `testAdapterMapsEveryDeclaredSdkField` (line 45)
- `testOnlyTrueValidationPasses` (line 53)
- `testLegacyPaymentTypeNamesAutoloadWithoutRenamingTheirImplementations` (line 65)

### `tests/Unit/Cloud/AwsConfigTest.php` (1)

- `testS3ClientConfigurationUsesRealSdkWithoutMakingRequests` (line 15)

### `tests/Unit/Cloud/AwsTest.php` (6)

- `testExplicitClientIsCheckedAndCached` (line 30)
- `testProviderClientIsResolvedOnce` (line 36)
- `testMissingClientReportsUnavailable` (line 42)
- `testFileUploadRejectsInvalidPathsBeforeAnyRequest` (line 47): 3 data-provider cases
- `testS3UrlsAndTheStandardClientClass` (line 60)
- `testAParameterLeftOutKeepsItsDefault` (line 68)

### `tests/Unit/Cloud/IpInfoDbTest.php` (7)

- `testCacheHitUsesStoredRecordWithoutHttp` (line 53): groups: services, http
- `testCachedRecordExpiresExactlyAtItsTimeToLive` (line 65): groups: services, http
- `testMissingOrExpiredCacheFetchesMapsAndStoresResponse` (line 85): 3 data-provider cases; groups: services, http
- `testHttpFailureCarriesStatusContext` (line 107): groups: services, http
- `testTransportFailureCarriesCurlContext` (line 119): groups: services, http
- `testTheApiBaseUrlDefaultsToTheRealApi` (line 132): groups: services, http
- `testRetiredStaticLoadFailsClearlyWithoutTouchingTheCache` (line 139): groups: services, http

### `tests/Unit/Cloud/S3MultipartTest.php` (7)

- `testBodyUploadCanonicalizesKeysAndWaitsForTheUploadedObject` (line 46): 5 data-provider cases; groups: services, s3
- `testSmallFileUploadUsesFileAndOptionalContentType` (line 55): groups: services, s3
- `testS3ObjectMapsItsParametersAndUploadsThroughTheExplicitClient` (line 64): groups: services, s3
- `testThresholdFileIsUploadedInPartsAndKeepsTheContentType` (line 77): groups: services, s3
- `testInitiationFailureDoesNotAttemptAbortWithoutAnUploadId` (line 89): groups: services, s3
- `testPartFailureAbortsTheStartedUploadAndWrapsSdkFailure` (line 101): groups: services, s3
- `testAFailedAbortDoesNotReplaceTheUploadFailure` (line 120): groups: services, s3

### `tests/Unit/Cloud/TwitterUserInfoTest.php` (2)

- `testKnownFieldsAreMappedAndExcludedFromExtraFields` (line 6)
- `testFieldsAddedAfterConstructionReturnNamesOrValues` (line 14)

### `tests/Unit/CodingRulesTest.php` (5)

- `testEverySourceFileParsesOnThisPhpRuntime` (line 51)
- `testAliasGuardHandlesPhp80NameTokens` (line 74): 6 data-provider cases
- `testClassAliasIsNeverUsed` (line 90)
- `testEveryClassIsDeclaredWhereItsPathSays` (line 99)
- `testClassesAreLoadedByTheAutoloaderNeverByInclude` (line 111)

### `tests/Unit/Core/AlertDefaultsTest.php` (2)

- `testDefaultBrokerLoadsItsConfigurationAndUsesTheRealLocalRabbitService` (line 41): groups: services, rabbitmq
- `testSubscriptionStorageRequiresAnExplicitProvider` (line 46)

### `tests/Unit/Core/AlertTest.php` (6)

- `testQueueProviderSuffixAndFallback` (line 52)
- `testSubscriptionsStoreExpirationAndUniqueId` (line 61): 6 data-provider cases
- `testListenerDecodesMessagesAndRefreshesExpiryOnTimeout` (line 76): 2 data-provider cases
- `testRetiredPublisherFailsBeforeInvokingCallbacksOrChangingSubscriptions` (line 95)
- `testRetiredPthreadScaffoldingNoLongerDeclaresAThreadClass` (line 104)
- `testUnimplementedLogAndSubscriptionListenerMethodsAreNoOps` (line 108)

### `tests/Unit/Core/BadInterfaceTest.php` (2)

- `testBothInterfaceNamesAutoloadAndRemainCompatible` (line 6)
- `testMessageIncludesClassMethodAndReason` (line 15)

### `tests/Unit/Core/CliTest.php` (15)

- `testUninitializedAndEmptyArguments` (line 30)
- `testArgumentsSwitchesAndCommandOverride` (line 41)
- `testOptionFormsAndAliases` (line 55)
- `testShortAliasTakesTheArgumentAfterItsOwnOptionOnly` (line 65)
- `testResourceIndexZeroIsAllowedAndShortOptionValuesAreEnumerated` (line 73)
- `testUnusableResourceIndexFallsBackToTheFirstArgument` (line 82): 4 data-provider cases
- `testEnumerationsMatchDocumentedExample` (line 88)
- `testInputLineCallbacks` (line 96)
- `testWrappedLinesAndWidthHandlers` (line 104)
- `testPrintAndDumpHandlers` (line 114)
- `testDefaultPrintAndDumpOutput` (line 122)
- `testLineAndErrorHandlers` (line 131)
- `testNormalQuietAndErrorOutput` (line 141)
- `testMissingArgvRaisesARuntimeException` (line 147)
- `testGetoptWrapperUsesTheReturnedOperandIndex` (line 155)

### `tests/Unit/Core/Collection/ConstraintTest.php` (9)

- `testClassAndInterfaceConstraintsAcceptMatchingMembers` (line 29)
- `testConstraintsRejectWrongMember` (line 39): 2 data-provider cases
- `testMalformedConstraintsAreRejected` (line 46): 6 data-provider cases
- `testInactiveControllersHaveNoChecks` (line 57)
- `testValidationPassesAndSuccessReceivesFilteredValue` (line 67): 4 data-provider cases
- `testNullFilterLeavesValueUnchanged` (line 76)
- `testValidationRejectsFailureResults` (line 83): 3 data-provider cases
- `testValidationExceptionIsPropagatedUnchanged` (line 90)
- `testValidationAndFilterMayIgnoreMembers` (line 97)

### `tests/Unit/Core/CollectionTest.php` (20)

- `testEmptyAndPopulatedIteration` (line 11)
- `testUnindexedMembersAndIgnoredMembers` (line 27)
- `testReplacingMembersCopiesWrappersAndHonorsMatchingIndexLength` (line 34)
- `testRangeLimitNormalizationAndCallbacks` (line 47)
- `testEmptyRangeRaisesOutOfRange` (line 60)
- `testCallbacksRunOncePerAddedMember` (line 66)
- `testFilterCanIgnoreAMemberAndRunsOnce` (line 75)
- `testValidatorExceptionsPropagate` (line 82)
- `testCopiesAreIndependentAndPreserveIndexZero` (line 89)
- `testCopyDestinationFormsAndFallbacks` (line 101)
- `testFreshCollectionAcceptsMemberReplacement` (line 115)
- `testIterationKeysMixRegisteredNamesAndNumericPositions` (line 124)
- `testRegisteredNumericZeroDoesNotBecomeTheCurrentPosition` (line 133)
- `testRangeLimitIsACountAndClipsAtTheEnd` (line 140)
- `testRangeRejectsStartAtTheMemberCount` (line 155)
- `testDirectNextKeepsItsMemberWrapperAndSentinelResults` (line 163)
- `testNestedTraversalsAndTheDirectCursorAreIndependent` (line 173)
- `testReturnedCursorsSatisfyNativeIteratorParameters` (line 190)
- `testAnIteratorRetainsItsMembersAndKeysWhenTheCollectionIsReplaced` (line 206)
- `testTraversalRetainsDuplicateKeysAndEmptyCollections` (line 216)

### `tests/Unit/Core/ConfigTest.php` (19)

- `testDefaultsBeforeInitialization` (line 62)
- `testUninitializedAccessThrows` (line 69): 3 data-provider cases
- `testInvalidBaseDirectory` (line 81): 3 data-provider cases
- `testLoadsValuesAndCachesThem` (line 98)
- `testPathsAreNormalizedAndBaseNamesAreRemoved` (line 110)
- `testEachConfigFileIsIncludedOnlyOnce` (line 124)
- `testNonStringKeyThrows` (line 135)
- `testMissingKeysAreCachedAndDefaultsPreserveTypes` (line 142)
- `testInvalidPhpConfigIsRejectedAndCanUseDefault` (line 153)
- `testDirectoriesAndUnreadableFilesAreNotLoadedAsConfig` (line 162)
- `testReferenceFilesAreReadOnlyOncePerNamespace` (line 174)
- `testEnumeratesValuesWithReferences` (line 183)
- `testReferenceValuesAndNamespaceCaching` (line 197)
- `testRejectsInvalidReferenceDocuments` (line 209): 4 data-provider cases
- `testMissingReferenceDocumentAndCachedMisses` (line 227)
- `testWholeReferencesAndNestedValues` (line 240)
- `testMissingWholeReferenceReportsTheOriginalKey` (line 258)
- `testInlineReferencesIncludingDuplicatesBooleansAndMalformedTokens` (line 267)
- `testNonScalarInlineReferenceThrows` (line 283)

### `tests/Unit/Core/Curl/ConfigTest.php` (5)

- `testExplicitConfigurationAndDefaults` (line 9)
- `testChromeSelectionProvidesTheChromeUserAgent` (line 23)
- `testInvalidSettingsAreRejected` (line 30): 7 data-provider cases
- `testCachingUsesWritableTemporaryDirectoryByDefault` (line 40)
- `testUnwritableCacheDirectoryIsRejected` (line 46)

### `tests/Unit/Core/Curl/RequestTest.php` (17)

- `testUrlParsingPreservesComponentsAndNoBodyDefaults` (line 9)
- `testInvalidUrls` (line 19): 5 data-provider cases
- `testMissingSchemeRaisesBadParamWithoutPhpNotices` (line 30): 4 data-provider cases
- `testFormKeysAndValuesSurviveEncoding` (line 37)
- `testUrlencodedArrayObjectAndStringBodies` (line 48)
- `testNonStringScalarInUrlencodedModeHasNoBody` (line 57)
- `testNestedFormValuesRaiseBadParamWithoutPhpWarnings` (line 62): 6 data-provider cases
- `testResourceFormValuesRaiseBadParamWithoutPhpWarnings` (line 79)
- `testFlatFormValuesKeepTheirEncoding` (line 88)
- `testJsonBodyAndContentType` (line 98)
- `testJsonBodiesStillAcceptNestedData` (line 104)
- `testJsonEncodingFailureIsRejected` (line 110)
- `testJsonPreservesFalsyBodies` (line 116): 5 data-provider cases
- `testRawModePreservesTheSuppliedBody` (line 127): 6 data-provider cases
- `testRawModeRequiresANonemptyStringContentType` (line 138): 5 data-provider cases
- `testNullRemainsTheNoBodyDefaultForJsonAndRawModes` (line 147)
- `testEmptyUrlencodedQueryStringIsRejected` (line 155)

### `tests/Unit/Core/Curl/ResponseTest.php` (37)

- `testDefaultRequestsSendTheFlatUserAgent` (line 38): groups: services, http
- `testFacadeAcceptsUrlsAndConfigurationObjects` (line 48): groups: services, http
- `testResponseDataAndTheUserAgentOfTheConfiguration` (line 59): groups: services, http
- `testTheServersStatusDecidesWhetherTheResponseIsOk` (line 71): 6 data-provider cases; groups: services, http
- `testStatusZeroIsNotOk` (line 78): groups: services, http
- `testScalarUrlConfiguration` (line 85): groups: services, http
- `testRequestDataIsSentAsTheBody` (line 90): groups: services, http
- `testJsonRequestDataIsSentWithItsContentTypeAndMethod` (line 102): groups: services, http
- `testExplicitMethodsAreSentWithoutABody` (line 114): 4 data-provider cases; groups: services, http
- `testFalsyBodiesReachTheServer` (line 124): 5 data-provider cases; groups: services, http
- `testLazyDomIsInitializedOnceForOrdinaryHtml` (line 141): groups: services, http
- `testFiletimeIsTheServersLastModifiedTimeOrMinusOne` (line 150): groups: services, http
- `testRedirectsAreFollowed` (line 157): groups: services, http
- `testFilesAndTemporaryCleanup` (line 165): groups: services, http
- `testCallerProvidedFilePersists` (line 176): groups: services, http
- `testSaveFlagsAndArraySavePaths` (line 187): groups: services, http
- `testCookiesTheServerSetsAreSavedAndThoseInTheFileAreSent` (line 205): groups: services, http
- `testAutomaticCookieFileIsRemovedWithTheResponse` (line 218): groups: services, http
- `testInvalidCookieFile` (line 229): 2 data-provider cases; groups: services, http
- `testDomAndXPathResults` (line 235): groups: services, http
- `testInvalidXPathReportsQuery` (line 245): groups: services, http
- `testDomAndXPathPreserveCallerLibxmlStateAndBufferedErrors` (line 255): 2 data-provider cases; groups: services, http
- `testXPathArgumentTypeErrorRestoresCallerLibxmlState` (line 278): 2 data-provider cases; groups: services, http
- `testHtmlParserWarningReachesCallerAndLeavesReportingEnabled` (line 289): groups: services, http
- `testFailureAfterTheServerSetsACookieLeavesNoTemporaryJar` (line 312): groups: services, http
- `testNonStringFlagsDoNotCreateFilesOrEnableDom` (line 333): groups: services, http
- `testFailedConstructionRemovesItsOwnFilesWhileTheExceptionIsAlive` (line 344): groups: services, http
- `testFailedConstructionPreservesCallerCookieFile` (line 364): groups: services, http
- `testAServerThatIsNotListeningIsAConnectError` (line 377): groups: services, http
- `testTransferFailureRetainsErrorDetails` (line 392): 3 data-provider cases; groups: services, http
- `testErrorAfterFileTransferStillFails` (line 414): groups: services, http
- `testRobotsRules` (line 424): 11 data-provider cases; groups: services, http
- `testRobotsCheckCanDenyOrAllowConstructor` (line 443): groups: services, http
- `testRobotsRulesForAnotherAgentIgnoreTheUserAgentLabel` (line 452): groups: services, http
- `testNoCookieFileIsCreatedUnlessCookiesAreAccepted` (line 459): groups: services, http
- `testFalsyTextBodyInitializesDomOnDemand` (line 467): groups: services, http
- `testUnavailableSavePathRaisesSystemErrorAfterWarning` (line 474): groups: services, http

### `tests/Unit/Core/DebugTest.php` (13)

- `testDisplayCollectionHelperAcceptsOnlyDisplayData` (line 16)
- `testDefaultKillHandlerExitsWithConfiguredStatus` (line 53)
- `testDisplayIsNotSuppressedByDefault` (line 61)
- `testKillHonorsAPlainExitStatus` (line 66)
- `testKillSanitizesInvalidNestedExitStatusAndEmptyMessage` (line 74)
- `testReturningCustomKillHandlerReachesTheFinalExit` (line 80)
- `testWebDisplayFormattingInAnIsolatedPlatformBranch` (line 87)
- `testSuppressionAndInactiveConfigurationPreventDisplay` (line 99)
- `testDisplayDumpAndMessageEventsCarryCallerAndCreationTime` (line 113)
- `testDisplayAndDumpTriggerOnlySupportedUserErrors` (line 131)
- `testDefaultCliHandlerDisplaysStructuredData` (line 147)
- `testDataDescriptionsUseTheMatchingFormat` (line 155)
- `testCustomKillHandlerReceivesCallerAndConvertedMessage` (line 170)

### `tests/Unit/Core/Encode/CsvTest.php` (6)

- `testFields2csvJoinsScalars` (line 9)
- `testFields2csvKeepsNumbers` (line 14)
- `testFields2csvOfNoFieldsIsAnEmptyLine` (line 20)
- `testFields2csvBlanksNonScalars` (line 27)
- `testFields2csvQuotesCommaAndQuote` (line 32)
- `testSerializeAndUnserializeAreNoOps` (line 38)

### `tests/Unit/Core/EventFacadeTest.php` (1)

- `testFacadeSharesFactoryAndDeliversHandlerResults` (line 7)

### `tests/Unit/Core/EventFactoryTest.php` (6)

- `testCreationHandlersListenersAndStoredData` (line 11)
- `testOnDemandCreationAndPerTriggerCallbacks` (line 27)
- `testDuplicateCanBeIgnored` (line 39)
- `testDuplicateRaisesSpecificException` (line 45)
- `testUnknownEventTypeRaisesSpecificException` (line 51)
- `testNonTriggerableTypeDoesNotInvokeHandler` (line 56)

### `tests/Unit/Core/EventResolverTest.php` (1)

- `testSharedNamespaceDeliversHandlerResultsToListeners` (line 7)

### `tests/Unit/Core/EventTest.php` (9)

- `testNamedEmptyEventAndMultipleListeners` (line 11)
- `testHandlerReplacementRunsBeforeListeners` (line 22)
- `testHandlerArgumentsStayPositionalRegardlessOfPayloadKey` (line 32): 5 data-provider cases
- `testFailureAbortsListeners` (line 51)
- `testCallAndEventAndStoredDataAreAggregatedForHandler` (line 59)
- `testListenerInputPriority` (line 75): 4 data-provider cases
- `testStoredNullCanBeReplacedWithNoOverwriteFlag` (line 93)
- `testInvalidName` (line 104): 2 data-provider cases
- `testInvalidDataKey` (line 114): 2 data-provider cases

### `tests/Unit/Core/ExceptionTest.php` (6)

- `testLegacyExceptionBaseKeepsExplicitCodesAndDerivesMissingCodes` (line 13)
- `testExplicitAndDerivedCodesAndMetadata` (line 23)
- `testUnavailableFeaturesExplainTheirContext` (line 36): 6 data-provider cases
- `testUnavailableFeatureNamesTheClassAndMethodThatRaisedIt` (line 41)
- `testUnavailableFeatureRaisedByAPlainFunctionNamesOnlyTheFunction` (line 47)
- `testUnavailableFunctionContext` (line 57)

### `tests/Unit/Core/Html/EncodeTest.php` (6)

- `testTypeLabels` (line 10): 11 data-provider cases
- `testScalarEscapingAndBooleanMarkers` (line 20)
- `testArraysObjectsKeysAndCustomTags` (line 30)
- `testNestedItemsAreIndentedPerLevelAndIntegerKeysAreNotShown` (line 43)
- `testResourcesUseDumpAndUnknownType` (line 52)
- `testUnserializationIsExplicitlyNotReady` (line 60)

### `tests/Unit/Core/Html/FormTest.php` (6)

- `testNullFieldsRenderAsEmptyTextAndTextarea` (line 7)
- `testEveryFormContextEscapesMarkupQuotesAndInvalidUtf8` (line 14)
- `testTextAndTextareaInputsEscapeNamesAndValues` (line 28)
- `testNestedFormsApplyNestedTypeMaps` (line 39)
- `testSerializeReturnsTheConstructedForm` (line 48)
- `testDecodeExplicitlyReportsFeatureNotReady` (line 54)

### `tests/Unit/Core/LegacyErrorMessagesTest.php` (20)

- `testErrorsRetainOperationContext` (line 11): 45 data-provider cases
- `testDuplicateKeyRetainsNonScalarValueDescription` (line 66)
- `testConfigReferenceErrorRetainsAllLookupKeys` (line 71)
- `testScalarDefaultErrorAndThreadFailureRetainDetails` (line 78)
- `testIgnoredCollectionMemberRemainsAnEmptyString` (line 89)
- `testUploadAndBrokerErrorsRetainTheOriginalExceptionContext` (line 96)
- `testValidationFailureDescribesTheSuppliedValueAndRule` (line 106): 4 data-provider cases
- `testRouteMissingErrorExposesBothCoordinates` (line 115)
- `testCrudErrorAcceptsUnspecifiedOperation` (line 124)
- `testDuplicateKeyErrorRetainsIndexAndNonScalarValue` (line 129)
- `testDuplicateKeyDescribesANonemptyScalarValue` (line 136)
- `testDuplicateKeyDescribesIndexesWithoutWarnings` (line 142)
- `testBadApiResponseRetainsDocumentedClassAndMethod` (line 156)
- `testSessionErrorsRetainReasonAndExpirationMetadata` (line 162)
- `testCurlSystemErrorRetainsDataAndDetails` (line 170)
- `testNotFoundStatusReportsCode404` (line 176)
- `testXpathErrorRetainsActualLibxmlDetailsWithoutDuplicatingMessage` (line 182)
- `testXpathErrorMessageNamesTheQueryOnceWhateverTheDetails` (line 198)
- `testScalarTypeErrorUsesItsSuppliedTypeWithoutAnUndefinedLocal` (line 203)
- `testSshParameterErrorMessage` (line 210)

### `tests/Unit/Core/LegacyListenerTest.php` (4)

- `testListenerFactoryUsesTheExistingLoaderContractAndSharedFactory` (line 21)
- `testHookablePassesItsEventDataToTheHandler` (line 31)
- `testListenerConstructorImmediatelyInvokesItsCallback` (line 40)
- `testStubReturnsTheListenersItWasGiven` (line 45)

### `tests/Unit/Core/LegacyMappingTest.php` (7)

- `testDeclaredCoreDataFieldsAreMapped` (line 11)
- `testCoreDataMarkerOptsIntoCreatingProperties` (line 15)
- `testCoreDataDoesNotCreateUndeclaredPropertiesByDefault` (line 20)
- `testListKeysAndIndexZeroDefaultFollowCurrentMappingRules` (line 25)
- `testNonObjectInputHasNothingToMap` (line 31)
- `testObjectFieldsMapOntoDeclaredProperties` (line 35)
- `testControllerExportsAreLimitedToFlatDataObjects` (line 42)

### `tests/Unit/Core/MapperTest.php` (20)

- `testReadsPropertiesByNameAndReflection` (line 52)
- `testReadErrors` (line 61): 4 data-provider cases
- `testIgnoredReadsReturnConfiguredSentinel` (line 77)
- `testWritesDeclaredProtectedAndReflectionProperties` (line 87)
- `testWriteErrors` (line 102): 4 data-provider cases
- `testIgnoredWritesAndDynamicProperties` (line 110)
- `testExportsPublicPropertiesAndOmitsNullFromStdClass` (line 126)
- `testListsAndObjectsPopulateProperties` (line 138)
- `testArgumentMapping` (line 150): 9 data-provider cases
- `testParamsSupportNamedPositionalAndEmptyLists` (line 173)
- `testParamsWithNumericKeysAreAPositionalList` (line 184)
- `testPositionalPropertiesKeepInheritanceOrderAndScopeVisibility` (line 191)
- `testPositionalMappingHonorsAConsumerProvidedIterator` (line 197)
- `testAnonymousMappersKeepTheirOwnPrivateSlots` (line 205)
- `testVisitReadsAndUpdatesSelectedPublicProperties` (line 218)
- `testRetiredPrivateReadOptionsRaiseAClearMappingError` (line 236): 3 data-provider cases
- `testPrivateReadFlagIsHarmlessForPublicOnlyObjects` (line 246)
- `testProtectedVisitPreservesReflectionFailure` (line 256)
- `testPrivateVisitIsIgnoredEvenWithObsoleteFlags` (line 271)
- `testMissingVisitThrowsCannotGetProperty` (line 278)

### `tests/Unit/Core/Md/ConvertTest.php` (9)

- `testMarkdownStringInstanceAndFileProduceEquivalentHtml` (line 7)
- `testMarkdownExtraTablesAndFencedCode` (line 22)
- `testRawHtmlAndUnsafeAddressesAreNeutralisedByDefault` (line 30): 7 data-provider cases
- `testOrdinaryMarkdownAndMarkdownExtraAreUnchangedBySafeMode` (line 50)
- `testCharacterEntitiesAreShownLiterallyInSafeMode` (line 60)
- `testTrustedTextCanLetRawHtmlThrough` (line 66)
- `testAnUnknownOptionIsRejected` (line 81)
- `testNonStringSourceIsRejected` (line 87)
- `testMissingFileRaisesInvalidSource` (line 92)

### `tests/Unit/Core/RandStrTest.php` (10)

- `testStrDefaultLengthAndCharset` (line 9)
- `testDefaultPoolDrawsFromDigitsAndBothCases` (line 15)
- `testStrCustomCharpoolAndLength` (line 22)
- `testStrGenerateAndInvoke` (line 36)
- `testInvokingAnInstanceReusesItsPoolAndLength` (line 47)
- `testStrGetStringWithExplicitLength` (line 56)
- `testStrOptionsAsList` (line 64)
- `testStrWithoutLowerAlpha` (line 71)
- `testStrNonStringCharpoolThrowsBadConfig` (line 77)
- `testStrTooSmallCharpoolThrows` (line 83)

### `tests/Unit/Core/RandTest.php` (11)

- `testGetWithinBounds` (line 9)
- `testGetMinEqualsMax` (line 22)
- `testZeroMaximumMeansTheDefaultMaximum` (line 29)
- `testGetRejectsMaxLessThanMin` (line 38)
- `testGetRejectsNegativeMin` (line 44)
- `testGetRejectsNonIntParams` (line 50)
- `testGetRejectsBadMaxParameters` (line 62)
- `testBadParamMessageNamesTheParameterAndOptionalDetails` (line 73)
- `testBytesLength` (line 79)
- `testInvokeAndGenerateMatchBounds` (line 88)
- `testInvocationWithoutArgumentsUsesTheConstructedBounds` (line 100)

### `tests/Unit/Core/Route/ControllerTest.php` (15)

- `testResolutionInjectsInputsLifecycleAndStatus` (line 63)
- `testSameWeightIsSkippedAndLaterWeightsResolve` (line 76)
- `testTraversalCanResolveAParentAndItsChild` (line 82)
- `testRulesIterateOverTheRouteByDefault` (line 90)
- `testEmptyPathSegmentsResolveLikeTheCleanResource` (line 100): 5 data-provider cases
- `testResolverCanConsumeUnmatchedSuffix` (line 120)
- `testAnExactRoutableMatchDoesNotNeedTheResolverInterface` (line 128)
- `testResourceTransformsAndNullTransformFallback` (line 136)
- `testCyclesAndDemands` (line 144): 4 data-provider cases
- `testIgnoredOrAbstractClassesDoNotResolve` (line 150): 4 data-provider cases
- `testUnresolvedAndProviderClassesDoNotStopIteration` (line 155)
- `testDebugSuppressInterface` (line 161)
- `testStringFactoryAndBaseInterface` (line 166)
- `testReservedNodesAndCustomSetsAreCachedSeparately` (line 171)
- `testInvalidControllerParameters` (line 180): 4 data-provider cases

### `tests/Unit/Core/Session/SessionTest.php` (20)

- `testStartRefreshIdAndSnapshot` (line 33)
- `testNonStringFlagsPreserveExistingSessionWithoutRefreshing` (line 49)
- `testStoredValuesCanBeReadAndRemoved` (line 59)
- `testNonceCanBeConsumedOnlyOnce` (line 68)
- `testNonceWithoutDataOrExpiryAndFalsyData` (line 76)
- `testMissingNonceIsRejected` (line 85)
- `testExpiredNonceIsRejectedWithoutSleeping` (line 90)
- `testNonceIsAcceptedAtExactlyItsTtl` (line 101)
- `testNonceIsExpiredOneSecondAfterItsTtl` (line 121)
- `testCorruptNonceTtlIsRejected` (line 129)
- `testInvalidNonceParameters` (line 137): 3 data-provider cases
- `testWeakRandomnessIsRejected` (line 147)
- `testInvalidSessionKey` (line 153)
- `testInvalidRefreshKey` (line 159): 2 data-provider cases
- `testNoCookieStartRequiresExplicitId` (line 164)
- `testNoCookieStartDisablesBothNativeCookieSettings` (line 169)
- `testDestroyNotifiesListenersAndCanRestart` (line 179)
- `testCookieSessionDestroyReportsCookieCleanup` (line 189)
- `testMissingSessionGlobalIsRejectedEvenWhenActive` (line 199)
- `testFailedStorageRetriesAndReturnsNoId` (line 207)

### `tests/Unit/Core/ShutdownTest.php` (11)

- `testNamedPrioritiesRunInDocumentedOrderAndHandlesAreUnique` (line 22)
- `testZeroIsAWeightAndEmptyValuesJoinTheDefaultQueue` (line 33)
- `testOutOfRangeWeightsAreRejected` (line 44): 3 data-provider cases
- `testDistinctWeightsRunBeforeDefaultAndAfterFirst` (line 51)
- `testEachCallbackRunsOnlyOnceAcrossRepeatedInvocation` (line 60)
- `testExplicitInvocationIsNotRepeatedAtPhpShutdown` (line 74)
- `testCallbackRegisteredDuringInvocationRunsAtPhpShutdown` (line 83)
- `testEqualWeightsRunNewestFirstWithoutLosingCallbacks` (line 93)
- `testRegisteredCallbackRunsAtActualPhpShutdown` (line 100)
- `testWeightCeilingStopsUnboundedInsertion` (line 105)
- `testWeightCeilingAllowsExactlyTheRemainingSlots` (line 110)

### `tests/Unit/Core/SshServerTest.php` (41)

- `testPasswordConnectionAndExecution` (line 90): groups: services, ssh
- `testDroppingAConnectedClientClosesItsSession` (line 98): groups: services, ssh
- `testRepeatedConnectIsRejected` (line 106): groups: services, ssh
- `testConnectionFailureIsReported` (line 112): groups: services, ssh
- `testPasswordFailureUsesTheExistingFrameworkException` (line 120): groups: services, ssh
- `testPublicKeyLoginWithARealKeyRemovesItsTemporaryFiles` (line 128): 2 data-provider cases; groups: services, ssh
- `testProvidedFingerprintIsChecked` (line 138): groups: services, ssh
- `testFingerprintMismatchIsReported` (line 145): groups: services, ssh
- `testPublicKeyTheServerDoesNotKnowIsRefused` (line 154): groups: services, ssh
- `testAKeyThatOpenSslCannotReadIsReportedAndLeavesNoFile` (line 162): groups: services, ssh
- `testAKeyLoginPrintsNothingToStandardError` (line 182): groups: services, ssh
- `testTheTemporaryPassphraseMustBeGenerated` (line 188): groups: services, ssh
- `testOpenSslMustBeUsable` (line 195): groups: services, ssh
- `testOperationsNeedAConnectionAndAnUnavailableExtensionIsReported` (line 201): groups: services, ssh
- `testFailedRemoteExecutionIsReported` (line 210): groups: services, ssh
- `testDisconnectIgnoresMissingConnectionOnlyWhenRequested` (line 221): groups: services, ssh
- `testPasswordFingerprintIsVerifiedBeforeAuthentication` (line 243): 4 data-provider cases; groups: services, ssh
- `testAnEmptyFingerprintKeepsPasswordAuthenticationUnpinned` (line 253): groups: services, ssh
- `testConstructorFingerprintWorksForPasswordAuthentication` (line 259): groups: services, ssh
- `testConstructorFingerprintRejectsTheWrongHostForBothAuthenticationModes` (line 265): groups: services, ssh
- `testProcessChecksSeeRealProcesses` (line 279): groups: services, ssh
- `testMissingRemoteProcessThrowsUnlessIgnored` (line 288): groups: services, ssh
- `testBackgroundExecutionReturnsThePidOfARunningProcess` (line 294): groups: services, ssh
- `testBackgroundExecutionWaitsTheRequestedRuntimeBeforeChecking` (line 302): groups: services, ssh
- `testBackgroundExecutionOfAProcessThatEndsEarlyFailsTheCheck` (line 311): groups: services, ssh
- `testAnInvalidRuntimeFallsBackToThreeSeconds` (line 317): groups: services, ssh
- `testBackgroundExecutionNeedsAPid` (line 325): groups: services, ssh
- `testKillArgumentsAreValidatedBeforeSendingSignals` (line 333): 11 data-provider cases; groups: services, ssh
- `testAProcessThatDiesOfTheFirstSignalIsKilledAtOnce` (line 340): groups: services, ssh
- `testAProcessThatIgnoresTheFirstSignalIsKilledByTheSecond` (line 347): groups: services, ssh
- `testKillWaitsForTheFirstSignalBeforeSendingTheSecond` (line 354): groups: services, ssh
- `testAProcessThatNeverExitsReportsTheTimeWaited` (line 392): groups: services, ssh
- `testASignalThatCannotBeSentIsReported` (line 400): groups: services, ssh
- `testASecondSignalThatCannotBeSentIsReported` (line 406): groups: services, ssh
- `testSftpOpenFailuresAreReportedBeforeTheMissingHelper` (line 414): groups: services, ssh
- `testSftpLocalOpenFailureIsReported` (line 420): groups: services, ssh
- `testSftpDownloadsARealFileAndReportsProgress` (line 433): groups: services, ssh
- `testShortAndEmptyFilesAreDownloadedWhole` (line 447): 3 data-provider cases; groups: services, ssh
- `testAFileThatReportsSizeZeroIsStillDownloaded` (line 457): groups: services, ssh
- `testALargeFileIsDownloadedInManyReads` (line 466): groups: services, ssh
- `testCallbackFailureStillClosesTheLocalAndRemoteStreams` (line 475): groups: services, ssh

### `tests/Unit/Core/SshTest.php` (8)

- `testRequiredConfigurationIsChecked` (line 20): 3 data-provider cases
- `testAuthenticationConfigurationMustBePresent` (line 26)
- `testPublicKeyConfigurationNeedsPrivateKey` (line 30)
- `testDeferredSubclassReportsUninitializedAuthentication` (line 34)
- `testOperationsRequireAConnection` (line 39): 6 data-provider cases
- `testProcessChecksKeepTheLegacyOutputHook` (line 45)
- `testInvalidPidUsesTheLegacyCompatibleParameterException` (line 50)
- `testTheParameterExceptionAutoloadsInAFreshRuntime` (line 54)

### `tests/Unit/Core/Template/ControllerTest.php` (21)

- `testNonStringFlagsDoNotSilenceMissingDesigns` (line 86)
- `testNonStringFlagsDoNotTransformTemplateOutput` (line 98)
- `testFailingTemplatesCloseTheirOutputBuffers` (line 108)
- `testDesignRootUsesConfigurationOrItsDocumentedFallback` (line 120)
- `testMarkdownReadFailureIsCaughtByTemplateResolver` (line 145)
- `testAbsolutePhpFileAndDisplayClass` (line 150)
- `testFileReadFailuresReportLibraryExceptions` (line 158): 4 data-provider cases
- `testPhpAndPlainHtmlFilesRenderAndCheckWithoutOutput` (line 172)
- `testUnusablePhpDesignsFallBackToHtml` (line 188)
- `testCheckingADesignNeverPrintsIt` (line 200)
- `testTemplatesWrittenByTheDeveloperKeepTheirRawHtml` (line 208)
- `testMarkdownAndGeneratedMarkdownFiles` (line 216)
- `testObjectAndClassDesignsReceiveDataAndCheckOnlyFlag` (line 232)
- `testInvalidDesignsAreRejected` (line 246): 4 data-provider cases
- `testAnExistingClassMustImplementTheDesignInterface` (line 252)
- `testDesignBasesPrefixesAndSeparators` (line 258)
- `testFormattingFlagsReplacementsAndOutput` (line 266)
- `testHtmlFormattingEncodesQuotesAndReplacesInvalidUtf8` (line 275)
- `testLoggerWritesDesignKindAndNormalizedName` (line 280)
- `testConstructorAndPreparedInterfacesControlDisplayTiming` (line 291)
- `testDefaultDisplayCallbackDelegatesToTemplateRendering` (line 310)

### `tests/Unit/Core/Template/ValidateControllerTest.php` (3)

- `testRetiredControllerFailsClearlyOnceItsArgumentsAreValid` (line 6)
- `testRetiredInputMethodFailsClearly` (line 12)
- `testConstructorRejectsInvalidInputAndCollection` (line 19): 2 data-provider cases

### `tests/Unit/Core/Template/ViewTest.php` (1)

- `testResourceSearchTriggersEventsForMatchingAncestorFiles` (line 18)

### `tests/Unit/Core/Text/EncodeTest.php` (8)

- `testSerializeString` (line 9)
- `testSerializeBoolAndNull` (line 14)
- `testSerializeScalarNumber` (line 22)
- `testSerializeNestedArrayIndents` (line 27)
- `testSerializeHonoursOptions` (line 35)
- `testSerializeObject` (line 47)
- `testSerializeNonPrintableString` (line 53)
- `testUnserializeThrowsFeatureNotReady` (line 60)

### `tests/Unit/Core/Util/Image/DimTest.php` (5)

- `testAliasesRatioAndString` (line 8)
- `testScalingMaintainsRatioAndReturnsOriginalWhenUnnecessary` (line 18)
- `testInstanceScalingModes` (line 28)
- `testExactMaximumDimensionsKeepTheOriginalObject` (line 36)
- `testInvalidSizes` (line 45): 2 data-provider cases

### `tests/Unit/Core/Util/Image/ImageTest.php` (6)

- `testBlobBase64SaveAndLoadUseRealImages` (line 12)
- `testDimensionExtractionClonesTheImageWithoutChangingItsPage` (line 25)
- `testSingleAxisResizePreservesTheOriginalRatio` (line 34): 6 data-provider cases
- `testMinimumBoundsAndEqualHeightDoNotIgnoreRequiredWidth` (line 49)
- `testSingleAxisConstructorsDelegateToProportionalResizing` (line 61)
- `testBothConstructorBoundsAreProportionalMinimums` (line 71)

### `tests/Unit/Core/Util/ListcheckTest.php` (4)

- `testLastSuppliedValueDefinesTheList` (line 12)
- `testMembershipUsesLooseComparison` (line 24)
- `testFailureInvokesRegisteredCallbackWithFactoryAndValue` (line 31)
- `testFailureCallbackExceptionPropagates` (line 41)

### `tests/Unit/Core/Util/Utf8Test.php` (2)

- `testLatinOneAndAlreadyValidUtf8` (line 7)
- `testEmptyValueAndArrayResultAreNotExposedAsString` (line 15)

### `tests/Unit/Core/Util/UtilityTest.php` (12)

- `testBooleanOptionsAreStrict` (line 27): 6 data-provider cases
- `testMissingOptionsAndScalarModes` (line 36)
- `testCopyPreservesTruthyScalarsAndRecursesArrays` (line 49)
- `testDefaultObjectCopyIsShallowAndIndependent` (line 60)
- `testObjectConversionsRecurseAndStdClassTakesPrecedence` (line 71)
- `testTimecodes` (line 82): 5 data-provider cases
- `testShortTimecodeAndNumericCoercion` (line 88)
- `testRelativeTimeUnits` (line 94): 14 data-provider cases
- `testRelativeTimeParsingDefaultsAndInvalidValues` (line 102)
- `testReservedSegmentsAndCustomDelimiter` (line 113)
- `testEveryReservedNameEscapesToADeclarableClass` (line 119)
- `testCustomRelativeTimeTableMayHaveNoMatchingUnit` (line 140)

### `tests/Unit/Core/Util/ValidationFactoryTest.php` (2)

- `testDefaultConstraintAcceptsThePairsItsHelperBuilds` (line 15)
- `testSubclassConstraintAllowsPairsAndPreservesTheirInputs` (line 25)

### `tests/Unit/Core/Util/ValidationTest.php` (14)

- `testOnlyStrictTruePassesAndStoredStringsAreAvailable` (line 26)
- `testValidationOptions` (line 38)
- `testExplicitRegexConstructorKeepsItsExistingArrayPayload` (line 51)
- `testFactoryInterfaceFailureHasItsMessage` (line 56)
- `testFactoryExceptionAutoloadsInAFreshProcess` (line 62)
- `testRegexMatchingAndMultiplePatterns` (line 68)
- `testRegexConfigurationFailures` (line 77): 4 data-provider cases
- `testInvalidRegexSyntaxProducesItsDescriptiveException` (line 87)
- `testPcreExecutionErrorRaisesPregError` (line 101)
- `testPcreExceptionExplainsNativeEngineErrors` (line 111): 5 data-provider cases
- `testInvalidPatternExceptionIncludesPatternAndNativeCodeName` (line 145)
- `testHostnameDefinerSuppliesAValidPatternWithoutChangingItsRawConstant` (line 153): 8 data-provider cases
- `testSupportedFilterIdsConstructSuccessfully` (line 164)
- `testInvalidFilterUsesItsConcreteException` (line 170)

### `tests/Unit/Core/Util/ValueTest.php` (4)

- `testStringability` (line 9): 7 data-provider cases
- `testResourceCanBeConvertedToStringWithoutClosingIt` (line 17)
- `testScalarRequirementReturnsTheUnchangedScalar` (line 24): 8 data-provider cases
- `testInvalidScalarRequirementsAndFallbacks` (line 30)

### `tests/Unit/Core/UuidTest.php` (14)

- `testV3MatchesRfc4122Vector` (line 11)
- `testV5MatchesRfc4122Vector` (line 20)
- `testV3AcceptsBracedAndUnhyphenatedNamespace` (line 29)
- `testV4FormatVersionAndVariant` (line 36)
- `testGetDefaultsToV4` (line 50)
- `testGetArrayFormV3AndV5` (line 56)
- `testGetWithNamespaceAndVersion4Throws` (line 68)
- `testGetWithNamespaceAndBadVersionThrows` (line 74)
- `testGetWithoutNamespaceRejectsVersionsOtherThanThreeFourOrFive` (line 80)
- `testInvalidNamespaceThrows` (line 87)
- `testInvokeGeneratesTheRequestedVersion` (line 104)
- `testToStringReturnsUuidForConstructorState` (line 114)
- `testConfiguredStateDrivesGenerateAndStringConversion` (line 119)
- `testGenerateUsesConstructorState` (line 135)

### `tests/Unit/Core/Xml/DomTest.php` (15)

- `testSubclassWithoutADocumentHasNoXPathResults` (line 9)
- `testInvalidXmlFileRaisesTheLibraryException` (line 14)
- `testHtmlConversionFailureRestoresLibxmlState` (line 22)
- `testGenericInputFailureReportsThePublicInputContract` (line 35)
- `testXmlLoadDocumentAndIterator` (line 43)
- `testExistingNodeProducesAnIndependentDocument` (line 61)
- `testEmptyDomAndXmlStringConstructor` (line 70)
- `testXmlFileConstructor` (line 77)
- `testHtmlLoadingAndAttributeStripping` (line 85)
- `testMalformedXmlRaisesLibraryException` (line 96)
- `testXPathResultsSupportIterationAndChildAccess` (line 101)
- `testEncoderRejectsUnrelatedXmlFormat` (line 121)
- `testObjectConversionGroupsRepeatedNodesPreservesEmptyFirstValue` (line 125)
- `testObjectConversionUsesNameAndIndexAttributes` (line 133)
- `testObjectConversionCanPreserveMixedParentText` (line 139)

### `tests/Unit/Core/Xml/EncodeTest.php` (23)

- `testScalarDocuments` (line 15): 8 data-provider cases
- `testObjectAndArrayTypes` (line 23)
- `testNestedNodesEscapingAndTypeDetection` (line 34)
- `testInvalidAndNumericKeysUseDefaultNodeAndPreserveKey` (line 44)
- `testMetaOptionsCustomRootChecksumsAndIndentation` (line 54)
- `testNamedNestedStructureAndRealFloatValues` (line 67)
- `testStructureMetadataFallbackForNonScalarMetaOption` (line 73)
- `testStructureMetadataUsesTheConfiguredRootChildIndentation` (line 79)
- `testStructureMetadataRetainsEveryObjectAndArrayField` (line 87)
- `testNestedArrayAndObjectTypeDetection` (line 109)
- `testDateAndBinaryLookingStringsGetTheirSchemaTypes` (line 115)
- `testIsoDatesAndTimesAreTypedAsDateTime` (line 123): 6 data-provider cases
- `testOtherTextIsAStringEvenWhenStrtotimeParsesIt` (line 132): 9 data-provider cases
- `testSingleLettersInAListAreStrings` (line 142)
- `testOnlyWholeBytesOfHexDigitsAreTypedAsHexBinary` (line 149): 7 data-provider cases
- `testArrayTypeDetectionInspectsTheFirstTenKeys` (line 157)
- `testDumpEnabledEmptyAndNumericStringObjectKeys` (line 166)
- `testResourceFallbackWithAndWithoutDumpRaisesNoWarnings` (line 173)
- `testLegacyIndexAndScalarTypeDecoding` (line 187)
- `testInstanceAndCompatibilityAlias` (line 193)
- `testRoundTripsValuesWithExplicitMetadata` (line 201): 18 data-provider cases
- `testAssocDecodingConvertsObjectsWithoutChangingScalarTypes` (line 217)
- `testLegacyXmlWithoutNewMetadataCanStillBeRead` (line 223)

### `tests/Unit/Data/ErrorDetailsTest.php` (6)

- `testValidationFailureCollectsStringFieldsAndKeepsItsMessage` (line 6)
- `testDataNotFoundRetainsLookupContext` (line 21)
- `testRandomFailurePreservesRequestedLength` (line 29)
- `testMissingOrEmptyDataStaysAnEmptyArray` (line 37)
- `testCliErrorExposesStatusUsageFlagAndData` (line 42)
- `testCloudErrorsExposeParameterAndChildClass` (line 53)

### `tests/Unit/Data/MapperTest.php` (27)

- `testBaseFieldListIsAbsentAndUnknownDumpTypesUseHumanFallback` (line 50)
- `testOnlyLiteralFlagsTransformFieldValues` (line 62)
- `testWebviewDataIsHtmlEncodedOnConstruction` (line 74)
- `testRuleConsumerReceivesConstructedAndExplicitRules` (line 83)
- `testFieldListUsesTheInstanceAndCachesPerClass` (line 91)
- `testConstructorsMapNamedAndPositionalDataAndIgnoreUnknownFields` (line 99)
- `testPositionalMappingKeepsPhp80DeclarationOrderAcrossInheritance` (line 109)
- `testPositionalMappingPlacesShadowedParentPrivateSlotLast` (line 118)
- `testFieldInspectionAndCallbacks` (line 126)
- `testInvalidFieldName` (line 146)
- `testMissingField` (line 151)
- `testMagicFieldAccessStrippingAndFallbacks` (line 156)
- `testEachFieldAndScalarConversions` (line 172)
- `testRecursiveHtmlEncodingClonesTheData` (line 189)
- `testTypeAndLifecycleInterfaces` (line 200)
- `testStringRepresentations` (line 209)
- `testInvalidStringifierThrows` (line 226): 3 data-provider cases
- `testKeyPrefixMappingPreservesUnmatchedKeysAndExistingMap` (line 232)
- `testInvalidPrefixThrows` (line 240)
- `testEmptyMappingKeyThrows` (line 246)
- `testNumericConversionPreservesNonNumericStrings` (line 253): 4 data-provider cases
- `testDumpFormatsAndStringFailureRecovery` (line 261)
- `testHtmlEncodingPlainObjectsAndUnsupportedResources` (line 279)
- `testUtf8FixOnlyTouchesSelectedStringFields` (line 291)
- `testMapAppliesMissingDefaultsAndOptionalEmptyDefaults` (line 299)
- `testRuleObjectConstructorAndRemapping` (line 312)
- `testInvalidMappingRules` (line 321): 3 data-provider cases

### `tests/Unit/Data/Orm/LegacyOrmTest.php` (4)

- `testStaticFacadeCachesALegalSubclassAndReturnsItsResults` (line 34)
- `testConstructorArrayConfiguresTheDriver` (line 41)
- `testADriverNeedsBothGetAndSet` (line 55)
- `testDefaultFacadeUsesRealNativeSessionsAndReturnsStoredData` (line 62)

### `tests/Unit/Data/Orm/SessionDriverTest.php` (8)

- `testHandlerObjectIsUsedDirectlyAndReturnsItsResults` (line 41)
- `testHandlerClassReceivesItsConstructorParameters` (line 50)
- `testInvalidExplicitHandlersFallBackToConfiguration` (line 60): 5 data-provider cases
- `testNativeOrmKeyOptionsAndConfiguration` (line 67)
- `testInvalidKeysThrowTheDeclaredParameterError` (line 74): 4 data-provider cases
- `testDisabledSessionStatusUsesItsFrameworkFailure` (line 81): 2 data-provider cases
- `testRealNativeSessionPersistsAcrossSeparateProcesses` (line 100)
- `testDestroyEndsTheSessionAndRemovesItsData` (line 109)

### `tests/Unit/Data/OrmMapTest.php` (3)

- `testObjectIsPreservedAndTakesPrecedence` (line 8)
- `testDataAndTypeConstructAMappedObject` (line 15)
- `testIncompleteSpecificationsAreRejected` (line 23): 4 data-provider cases

### `tests/Unit/Data/PhoneTest.php` (5)

- `testNationalAndLocalNanpFormatting` (line 8)
- `testEmptyInputAndProtectedValueExtensionPoint` (line 21)
- `testCountryOneAndTextExtensions` (line 30)
- `testInternationalNumbersGetTheirCountryCode` (line 47): 41 data-provider cases
- `testInternationalDialingPrefixAndExistingFormattedMetadata` (line 68)

### `tests/Unit/Data/ScalarTest.php` (9)

- `testScalarValuesAndType` (line 9): 4 data-provider cases
- `testNestedScalarAndUnserialization` (line 17)
- `testArrayAndRuleInputForms` (line 25)
- `testEmptyInputsUseFallbackAndUnsupportedInputsRemainNull` (line 32)
- `testPlainDisplay` (line 40)
- `testDefaultAndNullEncodingDisplayPlainText` (line 45)
- `testHtmlDisplayEncodesQuotesAndReplacesInvalidUtf8` (line 51)
- `testNonStringEncodingOptionsDoNotEnableHtmlOrComments` (line 57)
- `testHtmlAndCommentDisplay` (line 62)

### `tests/Unit/Data/TypedTest.php` (6)

- `testRelativeAndAbsoluteTypesAndMissingNames` (line 10)
- `testTypedLoadingUsesTheDiscriminatorOrExplicitOverride` (line 21)
- `testUnusableExplicitTypesFallBackToTheDiscriminator` (line 30): 4 data-provider cases
- `testAnExplicitTypeWinsOverTheDiscriminator` (line 37)
- `testMediaDefaultsAndExplicitMetadata` (line 43)
- `testHistoryPreservesProvidedTimestampsAndGeneratesMissingOnes` (line 52)

### `tests/Unit/Db/ConfigProvidersTest.php` (2)

- `testMongoConfigurationAndOptionalDefaults` (line 22)
- `testPdoConfigurationValues` (line 31)

### `tests/Unit/Db/LegacyControllerTest.php` (2)

- `testDriverConstructionConnectsWithItsSuppliedParameters` (line 22)
- `testStaticReadUsesTheCalledClass` (line 28)

### `tests/Unit/Db/Mongo/CaFileTest.php` (5)

- `testFileAdapterCallsItsDeclaredPathHook` (line 16)
- `testLiteralContentUsesRequestedPathAndReusesWrittenFile` (line 27)
- `testTemporaryCertificateIsRemovedAtNativePhpShutdown` (line 41)
- `testFailedFileWriteRaisesAnError` (line 49)
- `testEverySslClassLoadsByNameWithoutIncludingFiles` (line 65)

### `tests/Unit/Db/Mongo/CachedClientFailureTest.php` (1)

- `testFailedCachedPingEvictsTheActualClientAndRetriesAfterATransportOutage` (line 35): groups: services, mongo

### `tests/Unit/Db/Mongo/CrudTest.php` (24)

- `testNonDuplicateServerInsertFailureIsRethrownUnchanged` (line 24): groups: services, mongo
- `testLegacyAndModernCollectionsUseTheSameDatabase` (line 58): groups: services, mongo
- `testReadsSupportShapesSortingSkippingAndCountOnly` (line 73): groups: services, mongo
- `testClassAndCloneRecordsAndCallbacks` (line 85): groups: services, mongo
- `testPrefixReadsAndNamespacedCollections` (line 98): groups: services, mongo
- `testModernClientOptionAliasesAndExplicitDatabaseNames` (line 105): groups: services, mongo
- `testClientOptionsChooseTheServer` (line 116): groups: services, mongo
- `testClientOptionsAreKeptWhenSelectingAClient` (line 123): groups: services, mongo
- `testExpiredCachedPingUsesTheRealDatabaseAndKeepsTheClient` (line 131): groups: services, mongo
- `testCreateUpdateAndDeleteRoundTrip` (line 141): groups: services, mongo
- `testCreateSubcollectionsUpsertsAndDuplicateKeys` (line 151): groups: services, mongo
- `testDocumentedCollectionNamespaceAliasForCreate` (line 165): groups: services, mongo
- `testReplacementOperatorAndNamespacedWrites` (line 170): groups: services, mongo
- `testUpdatedRecordCountUsesTheRealAdapterWriteResult` (line 183): groups: services, mongo
- `testUpdateCountModesForReplacementAndOperators` (line 187): groups: services, mongo
- `testAnUpdateThatChangesNothingStillCountsTheMatchedRecord` (line 195): groups: services, mongo
- `testAnUpdateThatMatchesNothingIsNotModified` (line 199): groups: services, mongo
- `testInvalidDocumentWritePreservesTheDriverException` (line 204): groups: services, mongo
- `testLoadDefaultsAliasesAndStartWindow` (line 210): groups: services, mongo
- `testLoadOptionsAreValidated` (line 225): 9 data-provider cases; groups: services, mongo
- `testInvalidReadParametersFail` (line 235): 6 data-provider cases; groups: services, mongo
- `testMissingRecordsThrow` (line 243): groups: services, mongo
- `testMissingDeletesAndInvalidWriteParameters` (line 247): groups: services, mongo
- `testWriteParameterValidation` (line 254): 5 data-provider cases; groups: services, mongo

### `tests/Unit/Db/Mongo/DriverTest.php` (23)

- `testUriAndOptionsDerivationDoesNotNeedADatabase` (line 57)
- `testCollectionNamesAndDatabaseFallbacks` (line 72)
- `testInvalidCollectionNamesFail` (line 81): 2 data-provider cases
- `testCollectionNameMustBeAvailable` (line 86)
- `testDatabaseMustBeAvailableWithoutInterfaceOrFallback` (line 90)
- `testDatabaseNameMustHaveFallback` (line 94)
- `testInvalidDatabaseProviderFailsWithAUsableException` (line 99): 2 data-provider cases
- `testInvalidCommandsFailBeforeConnectionAccess` (line 105): 3 data-provider cases
- `testAffectedRecordFailuresPreserveCurrentPolicy` (line 111): 4 data-provider cases
- `testAffectedRecordCountIsAnInteger` (line 122)
- `testAffectedRecordsComeFromThePreviousUpdateResultNotFromTheServer` (line 127)
- `testAnUpdateResultWithoutMatchesKeepsTheNotModifiedPolicy` (line 134): 2 data-provider cases
- `testInvalidCollectionNameFailsBeforeDatabaseAccess` (line 142)
- `testExplicitLazyClientDefersNetworkFailureUntilTheFirstCommand` (line 146)
- `testEagerConnectionRetriesRealNetworkFailuresAndDoesNotCacheThem` (line 154)
- `testLazyClientsAreReusedWithoutRecordingASuccessfulPing` (line 164)
- `testCollectionInterfaceRejectsManualNameChanges` (line 171)
- `testShortnameInterfaceRejectsManualNameChanges` (line 175)
- `testInvalidDatabaseCollectionFactoryIsRejected` (line 179)
- `testClientLoadsWithoutOptionsAndWithoutWarnings` (line 188): groups: services, mongo
- `testPingOffsetIsSanitizedAndStoredWithClientCache` (line 201): groups: services, mongo
- `testPingTimestampWithoutAnOffsetIsNow` (line 215): groups: services, mongo
- `testRefreshedPingKeepsTheConfiguredOffset` (line 229): groups: services, mongo

### `tests/Unit/Db/Mongo/ReadPreferenceTest.php` (9)

- `testFlatsCopyOfTheTraitIsTheOneThatLoads` (line 38)
- `testTheDefaultIsPrimaryWithoutTags` (line 44)
- `testEveryLegacyModeIsSetAndReadBack` (line 65): 5 data-provider cases
- `testTagSetsAreKept` (line 76)
- `testTheArrayFormIsAcceptedForInternalCopies` (line 84)
- `testAnUnknownModeWarnsAndChangesNothing` (line 94)
- `testPrimaryRefusesTags` (line 102)
- `testSlaveOkayTogglesSecondaryPreferredAndReportsTheEarlierState` (line 109)
- `testSlaveOkayKeepsTheTagSets` (line 120)

### `tests/Unit/Db/MongoIdTest.php` (12)

- `testComposerLoadsThePatchedClass` (line 10)
- `testNativeSerializationRoundTripsTheIdentifierAndJson` (line 15)
- `testLegacyPhpPayloadsRemainReadable` (line 27)
- `testDirectLegacySerializationMethodsRetainTheirContract` (line 35)
- `testMalformedNativePayloadsFailWithoutChangingTheIdentifier` (line 46): 4 data-provider cases
- `testIsValidAcceptsIdentifiersAndRejectsEverythingElse` (line 60)
- `testIdentifierComponentsAreDecodedFromTheHexString` (line 72)
- `testIdentifierIsCopiedFromAnotherIdentifierObject` (line 82)
- `testInvalidIdentifierStringIsRejected` (line 89)
- `testIdPropertyIsReadOnlyAndRaisesTheDocumentedDeprecation` (line 96)
- `testHostnameIsTheMachinesHostname` (line 122)
- `testSetStateReturnsNothingAsTheVendoredPatchDoes` (line 127)

### `tests/Unit/Db/Pdo/ConnectionTest.php` (8)

- `testEquivalentParametersReuseTheConnectionAndForceNewIsIsolated` (line 25)
- `testConnectReturnsAnIsolatedConnectionOnlyWhenForced` (line 41)
- `testInterfaceSuppliesConnectionParameters` (line 56)
- `testNativeNumericFetchesAndExplicitStringOptions` (line 62)
- `testInvalidDriverDsnIsWrappedAsConnectError` (line 73)
- `testMissingConnectionParametersAreReported` (line 79)
- `testLoadStatementMapsRuleArrays` (line 85)
- `testIncompleteMultipleArgumentRulesAreRejected` (line 93)

### `tests/Unit/Db/Pdo/FileConfigTest.php` (1)

- `testConfiguredSqlRootAndDriverOptionOverloadUseRealSqlite` (line 20)

### `tests/Unit/Db/Pdo/PdoTest.php` (10)

- `testBareRecordFlagsMapRowsToGenericData` (line 8)
- `testPreparedStatementsRemainUnexecutedUnlessRequested` (line 32)
- `testUnrelatedOptionValuesDoNotExecuteStatements` (line 40)
- `testAliasesBindingAndExecuteFlags` (line 50)
- `testDistinctBoundParametersKeepTheirValuesAfterPrepareReturns` (line 63)
- `testBothBindingModesPreserveScalarTypes` (line 71)
- `testInvalidMapParameters` (line 80): 5 data-provider cases
- `testSqlFilesWithExplicitRootOrNoRoot` (line 91)
- `testBadSqlPathsReportPathAndReason` (line 104): 5 data-provider cases
- `testRecordsAndCallbacksUseNativeSqliteResults` (line 128)

### `tests/Unit/Db/Pdo/StatementTest.php` (15)

- `testPreparedSqlBindsCriteriaAndMapsColumnsAndOrdering` (line 43)
- `testLimitsDefaultSkipAndStringCriteria` (line 53)
- `testCriteriaJoinHashAndStructuredRelationsProduceExecutableJoins` (line 62)
- `testDecimalCriteriaSelectTheExactValue` (line 77)
- `testInnerJoinExcludesUnmatchedRowsAndLeftJoinKeepsThem` (line 85)
- `testInvalidJoinDirectionIsRejectedBeforeSqlPreparation` (line 94)
- `testInvalidStructuralRules` (line 100): 18 data-provider cases
- `testFetchOptionsAddRowsToTheCollection` (line 115)
- `testInvalidFetchOptionsAreRejected` (line 134): 4 data-provider cases
- `testInvalidAliasedColumnNamesAreRejected` (line 140): 7 data-provider cases
- `testAliasedColumnNamesMayContainDigitsAndUnderscoresAfterTheFirstLetter` (line 146)
- `testFetchCallbackConsumesActualRowsThroughABufferedNativeStatement` (line 155)
- `testExecutedRowsWithoutAFetchOptionAreAddedAsGenericData` (line 161)
- `testDeclaredJoinClauseCannotContainAStatementSeparator` (line 167)
- `testNotFoundMeansNoRowsWereFetched` (line 173)

### `tests/Unit/Db/RabbitMqTest.php` (15)

- `testInitialConnectionAndChannelAreReturnedAndReused` (line 56): groups: services, rabbitmq
- `testChannelCanEstablishItsOwnConnection` (line 72): groups: services, rabbitmq
- `testQueueDeclarationAndPublishUseDocumentedParameters` (line 82): groups: services, rabbitmq
- `testPhpAmqpLib2CallersStillGetTheLegacyConnectionClass` (line 100): groups: services, rabbitmq
- `testTheDefaultQueueIsDurableOnRabbitMq4` (line 123): groups: services, rabbitmq
- `testAnExplicitExclusiveQueueKeepsItsTransientDefault` (line 135): groups: services, rabbitmq
- `testAnExplicitDurableChoiceIsNeverOverridden` (line 147): groups: services, rabbitmq
- `testExplicitRoutingMessageAndCommandPaths` (line 158): groups: services, rabbitmq
- `testProviderOverridesDefaultsAndTrimsStringParameters` (line 173): groups: services, rabbitmq
- `testMissingConnectionParametersAreRejected` (line 180): 2 data-provider cases
- `testMissingHostIsRejectedBeforeNetworkConnection` (line 187)
- `testEmptyMessageIsRejected` (line 192)
- `testConnectionCacheKeyDependsOnTheConnectionParameters` (line 197)
- `testMissingQueueIsRejected` (line 211): groups: services, rabbitmq
- `testConfigNamespaceSuppliesPresentKeysAndKeepsDefaults` (line 217)

### `tests/Unit/FsmTest.php` (1)

- `testTheFiniteStateMachineDefinitionLoadsByItsPathName` (line 8)

### `tests/Unit/Input/MapTest.php` (6)

- `testArrayBecomesProperties` (line 9)
- `testObjectBecomesProperties` (line 16)
- `testScalarGoesToData` (line 26)
- `testEmptyInputHasNoProperties` (line 31)
- `testFalsyScalarInputIsTreatedAsEmpty` (line 40): 6 data-provider cases
- `testWhitespaceAndOtherNonEmptyScalarsAreData` (line 45)

### `tests/Unit/Lib/AppErrorTest.php` (3)

- `testSummariesPreserveDataAndExposeCurrentFormatting` (line 9): 10 data-provider cases
- `testLargePayloadSummariesAreTruncatedAndResourcesAreDescribed` (line 25)
- `testMissingParameterNamesAcceptStringsListsAndStringableMembers` (line 34): 7 data-provider cases

### `tests/Unit/Lib/LibTest.php` (6)

- `testDependencyMessagesIncludeOptionalMissingClassDetails` (line 7)
- `testRequiredValuesAndLists` (line 17)
- `testInvalidRequiredValues` (line 25): 7 data-provider cases
- `testPresentClassDependenciesPass` (line 37)
- `testMissingClassDependenciesRetainTheNormalizedClassSet` (line 43): 2 data-provider cases
- `testBadParameterMetadata` (line 54)

### `tests/Unit/OptionalIntegrationTest.php` (1)

- `testMissingIntegrationsExplainHowToInstallThem` (line 10)

### `tests/Unit/Orm/LegacyFieldErrorTest.php` (1)

- `testFieldErrorLoadsByItsOwnName` (line 7)

### `tests/Unit/Orm/LifecycleTest.php` (6)

- `testUnsupportedOperationsDoNothing` (line 29)
- `testCreateReadAndUpdateTrackTheirLifecycle` (line 36)
- `testDeleteWorksAfterReadAndOnlyOnce` (line 48)
- `testStorageHookFailuresExplainTheOperation` (line 60): 8 data-provider cases
- `testExistenceChecksAreCachedOnlyAfterAConcreteAnswer` (line 75)
- `testKeyAndFieldMappingRetainNamedAndPositionalValues` (line 84)

### `tests/Unit/Orm/ReportTest.php` (3)

- `testMetadataProviderSuppliesTheSourceAndIsRetained` (line 12)
- `testReportAcceptsDatabaseClassNamesWithoutInstantiatingThem` (line 20)
- `testReportRejectsNonDatabaseSources` (line 25)

### `tests/Unit/PhpVersionTest.php` (1)

- `testSuiteRunsOnPhp81` (line 10)

### `tests/Unit/Tmpl/DataTest.php` (4)

- `testArrayAndObjectMappingIncludeDeclaredAndDynamicValues` (line 8)
- `testArrayAndMagicPropertyAccessShareTheSameValues` (line 18)
- `testScalarConstructorPreservesValues` (line 35): 5 data-provider cases
- `testEmptyConstructorHasNoDynamicValues` (line 43)

### `tests/Unit/Tmpl/DesignOutputTest.php` (1)

- `testResolvableOutputForwardsTheOptionalTemplateData` (line 11)

### `tests/Unit/Tools/ApiDumpTest.php` (7)

- `testReferenceReturnChangesAreDetectedInBothDirections` (line 42)
- `testOlderBaselinesRequireFreshReferenceMetadata` (line 48)
- `testPhp80ParameterTypesAreDescribedFaithfully` (line 57): 3 data-provider cases
- `testParameterTypeControlStillFindsAChange` (line 66)
- `testANoticeFromTheSdksOldDeprecatedFolderNowMakesAClassUnloadable` (line 84)
- `testANoticeFromAnywhereMakesAClassUnloadable` (line 92)
- `testAStrictBootstrapDiscardsNothingEither` (line 101)

### `tests/Unit/Tools/DiagnosticsTest.php` (4)

- `testDiscoveryDiagnosticsFailEveryHarnessAction` (line 9): 9 data-provider cases
- `testDataProviderDiagnosticsFailEveryHarnessAction` (line 27): 9 data-provider cases
- `testCleanDiscoveryAndExecutionStillPass` (line 34)
- `testDiagnosticsDuringTestExecutionStillFail` (line 45): 3 data-provider cases

### `tests/Unit/Tools/ServicesToolTest.php` (2)

- `testItNamesTheServicesTheSelectedTestsNeed` (line 95): 22 data-provider cases
- `testAMissingListIsAUsageError` (line 100)

### `tests/Unit/Vendor/EncodingTest.php` (7)

- `testConversionPreservesValidUtf8AndRepairsLegacyBytes` (line 8): 13 data-provider cases
- `testNestedArraysAndWindowsEncodingAliases` (line 18)
- `testBomRemovalAndEncodingLabels` (line 27)
- `testIconvOptionsUseTheActualExtension` (line 39)
- `testLatin1ConversionsAcceptTheIconvOptionToo` (line 46)
- `testFixUtf8LeavesValuesThatAreNotTextAlone` (line 54)
- `testVendoredSourceHasNoCurlyBraceStringOffsets` (line 62)

### `tests/Unit/Vendor/JsMinifierTest.php` (5)

- `testWhitespaceCommentsStringsAndRegexArePreservedAsNeeded` (line 8): 28 data-provider cases
- `testPeekReturnsFalseAtTheEndOfTheInput` (line 47)
- `testCommentsPreserveTokenBoundariesAndStringContents` (line 60): 15 data-provider cases
- `testModernSyntaxKeepsItsMeaning` (line 90): 30 data-provider cases
- `testMalformedProgramsThrowAndRestoreOutputBuffer` (line 160): 4 data-provider cases

### `tests/Unit/Vendor/MarkdownTest.php` (8)

- `testQuoteHandlerRejectsANonmatchingExtensionMarker` (line 8)
- `testBothBundledLoadersWorkInAFreshPhpRuntime` (line 17)
- `testSupportedBlockAndInlineSyntax` (line 24): 47 data-provider cases
- `testRenderingThatChangedWithParsedown18` (line 34): 7 data-provider cases
- `testAnImageAddressCannotBreakOutOfItsAttribute` (line 50)
- `testConfigurationAndRepeatedParserInstances` (line 109)
- `testHtmlMarkupPreservesCallerLibxmlStateAndBufferedErrors` (line 123): 2 data-provider cases
- `testNestedHtml5MarkupReportsParserWarningsAndStillRenders` (line 136)

### `tests/Unit/Vendor/ParsedownApiTest.php` (12)

- `testTheOptionSettersReturnTheParserAndChangeTheOutput` (line 14)
- `testLineRendersInlineMarkdownOnly` (line 32)
- `testALinkInsideALinkIsNotNested` (line 40)
- `testSafeModeNeutralisesActiveContent` (line 47): 6 data-provider cases
- `testSafeModeKeepsOrdinaryLinksAndImages` (line 67)
- `testSafeModeKeepsParsedownExtraIdAndClassAttributesAndDropsRawHtml` (line 76)
- `testStrictModeRequiresASpaceAfterTheHeadingMarker` (line 84)
- `testPlainParsedownHandlesHtmlBlocks` (line 91)
- `testBlockParserEdgeCases` (line 100)
- `testSubclassHooksStillWork` (line 125)
- `testDefinitionListsWithBlankLines` (line 179)
- `testBlockMarkupContinuesAcrossBlankLines` (line 189)

### `tests/Unit/Vendor/YasumiDateQueryTest.php` (5)

- `testMissingAndUnparseableDatesUseTheCurrentTimestamp` (line 22): 3 data-provider cases
- `testValidDateYearAndLocaleAreKept` (line 30)
- `testCachedProvidersAreSharedAndDatesUpdate` (line 39)
- `testHolidayAndWorkingDayQueriesUseTheRealProvider` (line 48)
- `testScheduleComparisonUsesActualNativeDateTimeObjects` (line 55)
