<?php declare(strict_types=1);

namespace Netzhirsch\NnwebShowPropertiesInListing\Subscriber;

use Shopware\Core\Content\Product\Events\ProductListingCriteriaEvent;
use Shopware\Core\Content\Product\Events\ProductSearchCriteriaEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class ProductListingSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ProductListingCriteriaEvent::class => 'addPropertiesAssociation',
            ProductSearchCriteriaEvent::class => 'addPropertiesAssociation',
        ];
    }

    public function addPropertiesAssociation(ProductListingCriteriaEvent|ProductSearchCriteriaEvent $event): void
    {
        $criteria = $event->getCriteria();
        $criteria->addAssociation('properties');
        $criteria->addAssociation('properties.group');
    }
}
