<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * Every action the privacy action log records
 *
 * The set is closed and its values are the codes stored in the log's rows for good, so a value never changes and a
 * case is only ever added. Screens that show the log name each case with their own wording.
 *
 * @api
 */
enum JournalAction: string
{
    /**
     * A request was made
     */
    case RequestCreated = 'request_created';

    /**
     * A guest confirmed its request through the e-mailed link
     */
    case RequestConfirmed = 'request_confirmed';

    /**
     * A request was cancelled
     */
    case RequestCancelled = 'request_cancelled';

    /**
     * A guest request was not confirmed in time
     */
    case RequestExpired = 'request_expired';

    /**
     * A run started a request
     */
    case RequestStarted = 'request_started';

    /**
     * A run finished one entity of a request
     */
    case EntityProcessed = 'entity_processed';

    /**
     * A request completed
     */
    case RequestCompleted = 'request_completed';

    /**
     * A run of a request failed
     */
    case RequestFailed = 'request_failed';

    /**
     * A failed request was scheduled again
     */
    case RequestRetried = 'request_retried';

    /**
     * A run lost its lease and its request was marked failed
     */
    case RequestInterrupted = 'request_interrupted';

    /**
     * An export archive was downloaded
     */
    case ExportDownloaded = 'export_downloaded';

    /**
     * An export archive was deleted after its lifetime
     */
    case ArchiveDeleted = 'archive_deleted';

    /**
     * An admin user failed to confirm a destructive request with the password
     */
    case ReauthFailed = 'reauth_failed';

    /**
     * Records older than the store keeps them were anonymised
     */
    case RetentionAnonymised = 'retention_anonymised';

    /**
     * An inactive subject was given a request by the store's clean-up
     */
    case InactiveSubjectQueued = 'inactive_subject_queued';
}
