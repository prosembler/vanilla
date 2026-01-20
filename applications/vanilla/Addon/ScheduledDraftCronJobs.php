<?php
/**
 * @author Sooraj Francis <sfrancis@higherlogic.com>
 */

namespace Vanilla\Forum\Addon;

use Vanilla\AddonCronJobs;
use Vanilla\Forum\Draft\ScheduledDraftJob;
use Vanilla\Scheduler\Descriptor\CronJobDescriptor;

/**
 * Cron jobs for scheduled drafts
 */
class ScheduledDraftCronJobs extends AddonCronJobs
{
    /**
     * @inheritdoc
     */
    public function getCronJobDescriptors(): array
    {
        return [new CronJobDescriptor(ScheduledDraftJob::class, ScheduledDraftJob::getCronExpression())];
    }
}
