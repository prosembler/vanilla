<?php
/**
 */

namespace Vanilla\Models;

use Gdn_Session;
use Vanilla\Database\Operation\CurrentUserFieldProcessor;
use Vanilla\Database\Operation\CurrentDateFieldProcessor;

/**
 * Handle all-purpose reactions.
 */
class VanillaReactionModel extends PipelineModel
{
    /** @var Gdn_Session */
    private $session;

    /**
     * ReactionModel constructor.
     *
     * @param Gdn_Session $session
     */
    public function __construct(Gdn_Session $session)
    {
        parent::__construct("reaction");
        $this->session = $session;

        $dateProcessor = new CurrentDateFieldProcessor();
        $dateProcessor->setInsertFields(["dateInserted"]);
        $this->addPipelineProcessor($dateProcessor);

        $userProcessor = new CurrentUserFieldProcessor($this->session);
        $userProcessor->setInsertFields(["insertUserID"]);
        $this->addPipelineProcessor($userProcessor);
    }
}
