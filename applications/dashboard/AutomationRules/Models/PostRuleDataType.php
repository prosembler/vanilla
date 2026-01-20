<?php
/**
 * @author Olivier Lamy-Canuel <olamy-canuel@higherlogic.com>
 */

namespace Vanilla\Dashboard\AutomationRules\Models;

/**
 * Define what recipe can be applied to posts.
 */
class PostRuleDataType extends RuleDataType
{
    /**
     * @inheritdoc
     */
    protected function getAllTriggerClasses(): array
    {
        $postType = array_merge(DiscussionRuleDataType::getTriggers(), CommentRuleDataType::getTriggers());
        return array_unique($postType);
    }

    /**
     * @inheritdoc
     */
    protected function getAllActionsClasses(): array
    {
        $postType = array_merge(DiscussionRuleDataType::getActions(), EscalationRuleDataType::getActions());
        return array_unique($postType);
    }
}
