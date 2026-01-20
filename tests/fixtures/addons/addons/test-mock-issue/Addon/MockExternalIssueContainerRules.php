<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

namespace VanillaTests\Fixtures\Addons\TestMockIssue\Addon;

use Garden\Container\ContainerConfigurationInterface;
use Vanilla\AddonContainerRules;
use Vanilla\Dashboard\Models\AttachmentService;
use VanillaTests\Fixtures\Addons\TestMockIssue\MockAttachmentProvider;

/**
 * MockExternalIssue container rules for tests.
 */
class MockExternalIssueContainerRules extends AddonContainerRules
{
    /**
     * @inheritdoc
     */
    public function configureContainer(ContainerConfigurationInterface $container): void
    {
        $container
            ->rule(AttachmentService::class)
            ->addCall("addProvider", [new \Garden\Container\Reference(MockAttachmentProvider::class)]);
    }
}
