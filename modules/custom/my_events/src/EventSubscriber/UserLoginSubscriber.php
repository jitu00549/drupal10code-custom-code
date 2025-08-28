<?php

namespace Drupal\my_events\EventSubscriber; // सही namespace

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Drupal\user\Event\UserLoginEvent;
use Psr\Log\LoggerInterface;

class UserLoginSubscriber implements EventSubscriberInterface { // Class open

  protected $logger;

  // Constructor - dependency injection
  public function __construct(LoggerInterface $logger) {
    $this->logger = $logger;
  }

  /**
   * Event Subscribe list
   */
  public static function getSubscribedEvents() {
    return [
      UserLoginEvent::class => 'onUserLogin',
    ];
  }

  /**
   * जब user login करे तो यह function call होगा
   */
  public function onUserLogin(UserLoginEvent $event) {
    $account = $event->getAccount();

    // Log message
    $this->logger->info('User @name has logged in.', [
      '@name' => $account->getDisplayName(),
    ]);
  }

} // ✅ यह closing bracket बहुत important है
