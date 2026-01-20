<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Feature;

use Vanilla\FeatureFlagHelper;
use Vanilla\InjectableInterface;

/**
 * Feature determined by if a feature flag is enabled.
 */
class FeatureFlagFeature extends Feature
{
    public function __construct(string $featureID, private string $featureFlag)
    {
        parent::__construct($featureID);
    }

    /**
     * @inheritDoc
     */
    public function isEnabled(): bool
    {
        return FeatureFlagHelper::featureEnabled($this->featureFlag);
    }
}
