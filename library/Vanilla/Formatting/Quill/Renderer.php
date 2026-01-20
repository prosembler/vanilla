<?php
/**
 * @author Adam (charrondev) Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Formatting\Quill;

/**
 * Class for rendering BlotGroups into HTML.
 */
class Renderer
{
    /**
     * Render operations into HTML.
     *
     * @param BlotGroupCollection $blotGroups The blot groups to render.
     *
     * @return string
     */
    public function render(BlotGroupCollection $blotGroups): string
    {
        $result = "";
        foreach ($blotGroups as $index => $group) {
            $result .= $group->render();
        }

        return $result;
    }
}
