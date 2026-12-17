@customfield @customfield_conditional @javascript
Feature: Conditional hierarchical course custom field
  In order to capture structured conditional course metadata
  As an administrator or teacher
  I need to configure a conditional custom field and fill its branches on a course

  Background:
    Given the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |

  Scenario: Admin creates a conditional custom field using a preset and teacher fills it
    Given I log in as "admin"
    And I navigate to "Courses > Course custom fields" in site administration
    And I click on "Add a new category" "link"
    And I wait until the page is ready
    And I click on "Add a new custom field" "link"
    And I click on "Conditional field" "link"
    And I set the following fields to these values:
      | Name       | Delivery & Certificate |
      | Short name | delivery_cert          |
    And I select "Course delivery mode (Online / Offline)" from "Starter presets"
    And I click on "Save changes" "button" in the "Adding a new Conditional field" "dialogue"
    Then I should see "Delivery & Certificate"

    When I am on "Course 1" course homepage
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    And I set the field "Delivery mode" to "Online"
    And I click on "Synchronous" "radio"
    And I set the field "Platform" to "Google Meet"
    And I press "Save and display"
    Then I should see "Google Meet"
