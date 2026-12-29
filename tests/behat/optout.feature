@local @local_autograder
Feature: Asking not to be the grader
  In order to keep my name off automatic grades
  As a teacher
  I need a preference that I can set where the site offers it

  Background:
    Given the following "users" exist:
      | username | firstname | lastname |
      | teacher1 | Marina    | Castro   |

  Scenario: A teacher excludes themself and the choice is remembered
    Given the following config values are set as admin:
      | allowoptout | 1 | local_autograder |
    And I log in as "teacher1"
    And I follow "Preferences" in the user menu
    And I follow "Autograder preferences"
    And the field "Never record automatic grades in my name" matches value "0"
    When I set the field "Never record automatic grades in my name" to "1"
    And I press "Save changes"
    Then I should see "Preference saved."
    And I follow "Autograder preferences"
    And the field "Never record automatic grades in my name" matches value "1"

  Scenario: The page is not offered while the site does not allow it
    Given the following config values are set as admin:
      | allowoptout | 0 | local_autograder |
    And I log in as "teacher1"
    When I follow "Preferences" in the user menu
    Then I should not see "Autograder preferences"
