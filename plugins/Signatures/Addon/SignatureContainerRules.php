<?php
/**
 * @author Sooraj Francis <sfrancis@higherlogic.com>
 */

namespace Vanilla\Signature\Addon;

use Garden\Container\ContainerConfigurationInterface;
use Garden\Container\Reference;
use Vanilla\AddonContainerRules;
use Vanilla\Web\APIExpandMiddleware;

/**
 * Container configuration for Signature plugin.
 */
class SignatureContainerRules extends AddonContainerRules
{
    /**
     * @inheritdoc
     */
    public function configureContainer(ContainerConfigurationInterface $container): void
    {
        $container
            ->rule(APIExpandMiddleware::class)
            ->addCall("addExpander", [new Reference(\UserSignatureExpander::class)]);
    }
}
