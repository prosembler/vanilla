<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Forum\Tests\Controllers;

/**
 * Like {@link NewPostsAndDraftsControllerTest} but runs with the new drafts feature flag enabled.
 */
class NewPostsAndDraftsControllerTest extends PostAndDraftsControllerTest
{
    protected bool $useFeatureFlag = true;
}
