<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_autograder\task;

/**
 * The daily removal of the history that has passed the retention of the site.
 *
 * @package     local_autograder
 * @copyright   2026 Didactika.org
 * @author      Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      \local_autograder\task\purge_history
 */
final class purge_history_test extends \advanced_testcase {
    /**
     * A finished decision older than the retention and an old log row go; what is recent or still pending stays.
     */
    public function test_it_deletes_only_what_is_finished_and_older_than_the_retention(): void {
        global $DB;

        $this->resetAfterTest();
        set_config('retentiondays', 30, 'local_autograder');
        $old = time() - 31 * DAYSECS;
        $recent = time() - 29 * DAYSECS;
        $oldgraded = $this->decision(1, 'graded', $old);
        $oldpending = $this->decision(2, 'pending', $old);
        $recentgraded = $this->decision(3, 'graded', $recent);
        $oldlog = $this->log_row(1, $old);
        $recentlog = $this->log_row(3, $recent);

        $this->expectOutputString('local_autograder: purged 1 decision(s) and 1 log row(s).' . PHP_EOL);
        (new purge_history())->execute();

        $this->assertFalse($DB->record_exists('local_autograder_decision', ['id' => $oldgraded]));
        $this->assertTrue($DB->record_exists('local_autograder_decision', ['id' => $oldpending]));
        $this->assertTrue($DB->record_exists('local_autograder_decision', ['id' => $recentgraded]));
        $this->assertFalse($DB->record_exists('local_autograder_grade_log', ['id' => $oldlog]));
        $this->assertTrue($DB->record_exists('local_autograder_grade_log', ['id' => $recentlog]));
    }

    /**
     * A retention of zero keeps everything.
     */
    public function test_a_retention_of_zero_keeps_everything(): void {
        global $DB;

        $this->resetAfterTest();
        set_config('retentiondays', 0, 'local_autograder');
        $this->decision(1, 'graded', 1);
        $this->log_row(1, 1);

        $this->expectOutputString('');
        (new purge_history())->execute();

        $this->assertSame(1, $DB->count_records('local_autograder_decision'));
        $this->assertSame(1, $DB->count_records('local_autograder_grade_log'));
    }

    /**
     * The task has a name for the list of scheduled tasks.
     */
    public function test_it_has_a_name(): void {
        $this->assertSame(get_string('task:purge_history', 'local_autograder'), (new purge_history())->get_name());
    }

    /**
     * A decision last changed at the given moment.
     *
     * @param int $userid
     * @param string $status
     * @param int $when
     * @return int Its id.
     */
    private function decision(int $userid, string $status, int $when): int {
        global $DB;

        return $DB->insert_record('local_autograder_decision', (object) [
            'cmid' => 1,
            'courseid' => 1,
            'userid' => $userid,
            'status' => $status,
            'baselineduedate' => $when,
            'duedatereason' => 'submission',
            'scheduledgradetime' => $when,
            'timecreated' => $when,
            'timemodified' => $when,
        ]);
    }

    /**
     * A row of the grading log written at the given moment.
     *
     * @param int $userid
     * @param int $when
     * @return int Its id.
     */
    private function log_row(int $userid, int $when): int {
        global $DB;

        return $DB->insert_record('local_autograder_grade_log', (object) [
            'cmid' => 1,
            'courseid' => 1,
            'userid' => $userid,
            'outcome' => 'graded',
            'timecreated' => $when,
        ]);
    }
}
