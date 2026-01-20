<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

namespace Vanilla\Layout\View;

/**
 * Defines methods for legacy layout views.
 */
interface LegacyLayoutViewInterface extends LayoutViewInterface
{
    /**
     * Get the legacy type name. Eg. Vanilla/Post/Question.
     *
     * @return string
     */
    public function getLegacyType(): string;
}
