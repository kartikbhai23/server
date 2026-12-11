<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_Sharing\BackgroundJob;

use OCA\Files_Sharing\External\Manager;
use OCP\AppFramework\Utility\ITimeFactory;
use OCP\BackgroundJob\TimedJob;

class CleanupRemoteStorages extends TimedJob {
	public function __construct(
		ITimeFactory $time,
		private Manager $externalManager,
	) {
		parent::__construct($time);
		// Run once a week
		$this->setInterval(7 * 24 * 3600);
	}

	#[\Override]
	protected function run(mixed $argument): void {
		$this->externalManager->cleanupRemoteStorages();
	}
}
