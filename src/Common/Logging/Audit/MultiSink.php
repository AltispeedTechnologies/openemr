<?php

/**
 * Writes the audit event to multiple sinks
 *
 * @package   OpenEMR
 * @link      https://www.open-emr.org
 * @author    Eric Stern <erics@opencoreemr.com>
 * @copyright Copyright (c) 2026 Eric Stern
 * @license   https://github.com/openemr/openemr/blob/master/LICENSE GNU General Public License 3
 */

declare(strict_types=1);

namespace OpenEMR\Common\Logging\Audit;

readonly class MultiSink implements SinkInterface
{
    /**
     * @param SinkInterface[] $sinks
     */
    public function __construct(
        private array $sinks,
    ) {
    }

    public function record(Event $event): void
    {
        $committedFailure = null;
        foreach ($this->sinks as $sink) {
            try {
                $sink->record($event);
            } catch (\RuntimeException $failure) {
                if ($event->committedWrite) {
                    $committedFailure ??= $failure;
                    continue;
                }
                \OpenEMR\BC\ServiceContainer::getLogger()->error('The audit log could not be written', [
                    'exception' => $failure,
                ]);
            }
        }
        if ($committedFailure !== null) {
            throw $committedFailure;
        }
    }
}
