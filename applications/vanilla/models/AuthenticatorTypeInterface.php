<?php
/**
 * @author David Barbier <dbarbier@higherlogic.com>
 */

namespace Vanilla\Models;

/**
 * Implement this on classes that need to provide authenticator type data.
 */
interface AuthenticatorTypeInterface
{
    /**
     * Return data for the authenticator type.
     *
     * @return array
     */
    public function getAuthenticatorType(): array;
}
