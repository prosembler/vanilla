<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

namespace Vanilla\QnA\Layout\View;

/**
 * Legacy view type for new question view.
 */
class LegacyNewQuestionLayoutView implements \Vanilla\Layout\View\LegacyLayoutViewInterface
{
    /**
     * @inheritdoc
     */
    public function getName(): string
    {
        return "New Question Form";
    }

    /**
     * @inheritdoc
     */
    public function getType(): string
    {
        return "newQuestion";
    }

    /**
     * @inheritdoc
     */
    public function getLegacyType(): string
    {
        return "Vanilla/Post/Question";
    }
}
