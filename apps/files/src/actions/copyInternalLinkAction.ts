/*!
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import type { IFileAction } from '@nextcloud/files'

import LinkSvg from '@mdi/svg/svg/link.svg?raw'
import { showError, showSuccess } from '@nextcloud/dialogs'
import { translate as t } from '@nextcloud/l10n'
import { generateUrl } from '@nextcloud/router'
import { isPublicShare } from '@nextcloud/sharing/public'

export const action: IFileAction = {
	id: 'copy-internal-link',
	displayName: () => t('files', 'Copy internal link'),
	iconSvgInline: () => LinkSvg,

	enabled({ nodes }) {
		if (nodes.length !== 1 || !nodes[0]?.fileid) {
			return false
		}
		return !isPublicShare()
	},

	async exec({ nodes }) {
		const node = nodes[0]
		if (!node?.fileid) {
			return false
		}

		const internalLink = `${window.location.origin}${generateUrl('/f/' + node.fileid)}`
		try {
			await navigator.clipboard.writeText(internalLink)
			showSuccess(t('files', 'Internal link copied to clipboard'))
			return true
		} catch {
			showError(t('files', 'Failed to copy internal link to clipboard'))
			return false
		}
	},
}
