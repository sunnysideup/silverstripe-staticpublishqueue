<?php

namespace SilverStripe\StaticPublishQueue\Task;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use DateTime;
use stdClass;
use SilverStripe\Control\Director;
use SilverStripe\Dev\BuildTask;
use SilverStripe\ORM\DataList;
use SilverStripe\ORM\FieldType\DBDatetime;
use SilverStripe\StaticPublishQueue\Job\StaticCacheFullBuildJob;
use Symbiote\QueuedJobs\DataObjects\QueuedJobDescriptor;
use Symbiote\QueuedJobs\Services\QueuedJob;
use Symbiote\QueuedJobs\Services\QueuedJobService;

class StaticCacheFullBuildTask extends BuildTask
{
    protected static string $commandName = 'StaticCacheFullBuildTask';

    protected string $title = 'Static cache full build';

    protected static string $description = 'Queues a StaticCacheFullBuildJob';

    /**
     * Queue up a StaticCacheFullBuildJob
     * Check for startAfter param and do some sanity checking
     *
     * @return int
     */
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $job = new StaticCacheFullBuildJob();
        $signature = $job->getSignature();
        // see if we already have this job in a queue
        $filter = [
            'Signature' => $signature,
            'JobStatus' => [
                QueuedJob::STATUS_NEW,
                QueuedJob::STATUS_INIT,
            ],
        ];
        $existing = DataList::create(QueuedJobDescriptor::class)->filter($filter)->first();
        if ($existing && $existing->exists()) {
            $this->log(sprintf(
                'There is already a %s in the queue, added %s %s',
                StaticCacheFullBuildJob::class,
                $existing->Created,
                $existing->StartAfter ? 'and set to start after ' . $existing->StartAfter : ''
            ));
            return Command::FAILURE;
        }
        if ($input->getOption('startAfter')) {
            $now = DBDatetime::now();
            $today = $now->Date();
            $startTime = $input->getOption('startAfter');

            // move to tomorrow if the starttime has passed today
            if ($now->Time24() > $startTime) {
                $timestamp = strtotime($today . ' ' . $startTime . ' +1 day');
                $dayWord = 'tomorrow';
            } else {
                $timestamp = strtotime($today . ' ' . $startTime);
                $dayWord = 'today';
            }
            $startAfter = (new DateTime())->setTimestamp($timestamp);
            $thisTimeTomorrow = (new DateTime())->setTimestamp(strtotime($now . ' +1 day'))->getTimestamp();

            // sanity check that we are in the next 24 hours - prevents some weird stuff sneaking through
            if ($startAfter->getTimestamp() > $thisTimeTomorrow || $startAfter->getTimestamp() < $now->getTimestamp()) {
                $this->log('Invalid startAfter parameter passed. Please ensure the time format is HHmm e.g. 1300');
                return Command::FAILURE;
            }

            $this->log(sprintf(
                '%s queued for %s %s.',
                StaticCacheFullBuildJob::class,
                $startAfter->format('H:m'),
                $dayWord
            ));
        } else {
            $startAfter = null;
            $this->log(StaticCacheFullBuildJob::class . ' added to the queue for immediate processing');
        }
        $job->setJobData(0, 0, false, new stdClass(), [
            'Building static cache for full site',
        ]);
        QueuedJobService::singleton()->queueJob($job, $startAfter instanceof DateTime ? $startAfter->format('Y-m-d H:i:s') : null);
        return Command::SUCCESS;
    }

    protected function log($message)
    {
        $newLine = Director::is_cli() ? PHP_EOL : '<br>';
        echo $message . $newLine;
    }

    public function getOptions(): array
    {
        return [new InputOption('startAfter', null, InputOption::VALUE_REQUIRED, 'do something specific')];
    }
}
