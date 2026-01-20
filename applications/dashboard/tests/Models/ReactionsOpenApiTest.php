<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

namespace VanillaTests\Reactions;

use VanillaTests\OpenAPIBuilderTrait;
use VanillaTests\VanillaTestCase;

/**
 * Tests for the Reactions openApi.
 */
class ReactionsOpenApiTest extends VanillaTestCase
{
    use OpenAPIBuilderTrait;

    public static $addons = ["vanilla"];

    /**
     * Test that the reactionType parameter is added to the /discussions get endpoint.
     */
    public function testReactionsAdditionsToOpenAPI()
    {
        $builder = $this->createOpenApiBuilder();
        $data = $builder->generateFullOpenAPI();
        $discussionsGetParams = array_column($data["paths"]["/discussions"]["get"]["parameters"], "name");
        $this->assertContains("reactionType", $discussionsGetParams);
    }
}
