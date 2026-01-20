<?php
/**
 */

namespace Vanilla\Web\ContentSecurityPolicy;

/**
 * Content security policy provider interface
 */
interface ContentSecurityPolicyProviderInterface
{
    /**
     * Get content security policies.
     *
     * @return Policy[]
     */
    public function getPolicies(): array;
}
