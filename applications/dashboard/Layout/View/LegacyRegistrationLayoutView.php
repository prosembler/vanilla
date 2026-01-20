<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

namespace Vanilla\Dashboard\Layout\View;

use Vanilla\Layout\View\LegacyLayoutViewInterface;

/**
 * Legacy view type for registration view.
 */
class LegacyRegistrationLayoutView implements LegacyLayoutViewInterface
{
    /**
     * @inheritdoc
     */
    public function getName(): string
    {
        return "Registration";
    }

    /**
     * @inheritdoc
     */
    public function getType(): string
    {
        return "registration";
    }

    /**
     * @inheritdoc
     */
    public function getLegacyType(): string
    {
        return "Dashboard/Entry/Register";
    }
}
