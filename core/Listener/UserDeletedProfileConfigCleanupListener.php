<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-only
 */

namespace OC\Core\Listener;

use OC\Core\Db\ProfileConfigMapper;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\User\Events\UserDeletedEvent;

/**
 * @template-implements IEventListener<UserDeletedEvent>
 */
class UserDeletedProfileConfigCleanupListener implements IEventListener {
	public function __construct(
		private readonly ProfileConfigMapper $profileConfigMapper,
	) {
	}

	public function handle(Event $event): void {
		if (!$event instanceof UserDeletedEvent) {
			return;
		}

		$this->profileConfigMapper->deleteByUser($event->getUser()->getUID());
	}
}
