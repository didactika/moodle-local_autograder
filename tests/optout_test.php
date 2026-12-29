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

namespace local_autograder;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/local/autograder/lib.php');

/**
 * The page where a person asks not to be the grader: how it is reached, who may change the preference and what it saves.
 *
 * @package     local_autograder
 * @copyright   2026 Didactika.org
 * @author      Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      ::local_autograder_extend_navigation_user_settings
 * @covers      ::local_autograder_user_preferences
 * @covers      \local_autograder\form\optout_form
 */
final class optout_test extends \advanced_testcase {
    /**
     * The preferences of a person link to the page only while the site offers it.
     */
    public function test_the_preferences_link_to_the_page_only_while_offered(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();

        set_config('allowoptout', 0, 'local_autograder');
        $this->assertCount(0, $this->preferences_node($user)->children);

        set_config('allowoptout', 1, 'local_autograder');
        $links = $this->preferences_node($user)->children;
        $this->assertCount(1, $links);
        $link = $links->getIterator()->current();
        $this->assertSame(get_string('preference:heading', 'local_autograder'), $link->text);
        $this->assertStringContainsString('/local/autograder/optout.php', $link->action->out(false));
        $this->assertEquals($user->id, $link->action->get_param('userid'));
    }

    /**
     * A person changes their own preference; changing the one of somebody else takes the right to edit their profile.
     */
    public function test_who_may_change_the_preference(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        $permission = local_autograder_user_preferences()['local_autograder_optout']['permissioncallback'];

        $this->setUser($user);
        $this->assertTrue($permission((int) $user->id));
        $this->assertFalse($permission((int) $other->id));

        $this->setAdminUser();
        $this->assertTrue($permission((int) $other->id));
    }

    /**
     * The form of the page sends back the person it is about and whether the box was ticked.
     */
    public function test_the_form_sends_the_choice(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        \local_autograder\form\optout_form::mock_submit(['userid' => $user->id, 'optout' => 1]);
        $data = (new \local_autograder\form\optout_form())->get_data();

        $this->assertEquals(1, $data->optout);
        $this->assertEquals($user->id, $data->userid);
    }

    /**
     * The preferences node of a person, after the plugin added what it adds.
     *
     * @param \stdClass $user
     * @return \navigation_node
     */
    private function preferences_node(\stdClass $user): \navigation_node {
        $node = new \navigation_node('Preferences');
        local_autograder_extend_navigation_user_settings(
            $node,
            $user,
            \context_user::instance($user->id),
            get_course(SITEID),
            \context_course::instance(SITEID)
        );

        return $node;
    }
}
