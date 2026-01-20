<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

namespace Vanilla\Dashboard\Activity;

/**
 * Class representing the Followed Posts activity group.
 */
class FollowedPostsActivityGroup extends ActivityGroup
{
    /**
     * @inheritdoc
     */
    public static function getActivityGroupID(): string
    {
        return "followedPosts";
    }

    /**
     * @inheritdoc
     */
    public static function getPreferenceLabel(): string
    {
        return t("Posts");
    }

    /**
     * @inheritdoc
     */
    public static function getPreferenceDescription(): ?string
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    public static function getParentGroupClass(): ?string
    {
        return NotificationsActivityGroup::class;
    }
}
