<?php

namespace SilverStripe\StaticPublishQueue\Test\SiteTreePublishingEngineTest\Model;

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Dev\TestOnly;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\ORM\ArrayList
  * NEW: SilverStripe\Model\List\ArrayList ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\ORM\ArrayList - renamed to ArrayList. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\List\ArrayList;
use SilverStripe\StaticPublishQueue\Contract\StaticPublishingTrigger;

class StaticPublishingTriggerPage extends SiteTree implements TestOnly, StaticPublishingTrigger
{
    private static $table_name = 'SPQ_StaticPublishingTriggerPage';

    public function generatePublishable($url, $prio)
    {
        $obj = StaticallyPublishablePage::create();
        $obj->url = $url;
        $obj->prio = $prio;

        return $obj;
    }

    public function objectsToUpdate(array $context): ?ArrayList
    {
        switch ($context['action']) {
            case 'publish':
                return new ArrayList([$this->generatePublishable('/updateOnPublish', 10)]);
            case 'unpublish':
                return new ArrayList([$this->generatePublishable('/updateOnUnpublish', 10)]);
        }
    }

    /**
     * Remove the object on unpublishing (the parent will get updated via objectsToUpdate).
     */
    public function objectsToDelete(array $context): ?ArrayList
    {
        switch ($context['action']) {
            case 'publish':
                return new ArrayList([$this->generatePublishable('/deleteOnPublish', 10)]);
            case 'unpublish':
                return new ArrayList([$this->generatePublishable('/deleteOnUnpublish', 10)]);
        }
    }
}
