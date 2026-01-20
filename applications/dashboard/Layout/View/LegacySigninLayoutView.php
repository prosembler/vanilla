<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

namespace Vanilla\Dashboard\Layout\View;

use Vanilla\Layout\View\LegacyLayoutViewInterface;

/**
 * Legacy view type for signin.
 */
class LegacySigninLayoutView implements LegacyLayoutViewInterface
{
    /**
     * @inheritdoc
     */
    public function getName(): string
    {
        return "Sign In";
    }

    /**
     * @inheritdoc
     */
    public function getType(): string
    {
        return "signin";
    }

    /**
     * @inheritdoc
     */
    public function getLegacyType(): string
    {
        return "Dashboard/Entry/Signin";
    }
}
