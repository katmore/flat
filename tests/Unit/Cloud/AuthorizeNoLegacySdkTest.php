<?php
namespace flat\test\Unit\Cloud;
use PHPUnit\Framework\TestCase;
class AuthorizeNoLegacySdkTest extends TestCase
{
    /**
     * @return string[]
     */
    private function sources(): array
    {
        $root = dirname(__DIR__, 3).'/src/flat/cloud';
        $files = new \RegexIterator(new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root)), '/\.php$/');
        $paths = [];
        foreach ($files as $file) $paths[] = $file->getPathname();
        sort($paths);
        return $paths;
    }
    public function testNoFileReachesForARemovedLegacySdkClass()
    {
        // SDK 2.x deleted lib/deprecated/ entirely. A reference to one of these global class
        // names is a fatal error at run time, so it must never come back (MOD-409, MOD-410).
        $removed = ['AuthorizeNetAIM', 'AuthorizeNetAIM_Response', 'AuthorizeNetARB', 'AuthorizeNetCIM',
            'AuthorizeNetCP', 'AuthorizeNetDPM', 'AuthorizeNetSIM', 'AuthorizeNetSOAP', 'AuthorizeNetTD',
            'AuthorizeNetCustomer', 'AuthorizeNetPaymentProfile', 'AuthorizeNetTransaction',
            'AuthorizeNet_Subscription', 'AuthorizeNetGetSubscriptionList', 'AuthorizeNetSubscriptionListPaging',
            'AuthorizeNetRequest', 'AuthorizeNetResponse', 'AuthorizeNetException'];
        $checked = 0;
        foreach ($this->sources() as $path) {
            $code = file_get_contents($path);
            $checked++;
            foreach ($removed as $class) {
                // Only a root-namespace reference reaches the SDK's deleted class; flat declares
                // classes of its own whose short names collide (AuthorizeNetARB, AuthorizeNetTransaction).
                $this->assertDoesNotMatchRegularExpression(
                    '/(extends|new|instanceof|catch\s*\(|use)\s+\\\\'.$class.'\b/',
                    $code,
                    $path.' must not reference the removed SDK class '.$class
                );
            }
        }
        $this->assertGreaterThan(40, $checked, 'the scan must cover the Authorize.Net sources');
    }
    public function testNoFileStillClaimsItIsDeprecatedAndDoomed()
    {
        // The blanket notice of v1.73.1 said every one of these classes would be removed in v2.X.
        // The maintainer decided otherwise on 2026-12-14: they were ported, not removed.
        foreach ($this->sources() as $path) {
            $code = file_get_contents($path);
            $this->assertStringNotContainsString('@deprecated since v1.73.1', $code, $path.' carries a withdrawn deprecation notice');
            $this->assertStringNotContainsString('removed in v2.X', $code, $path.' claims a removal that is not happening');
        }
    }
}
