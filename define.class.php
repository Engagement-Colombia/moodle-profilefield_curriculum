<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Curriculum profile field definition.
 *
 * @package    profilefield_curriculum
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Class profile_define_curriculum
 *
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class profile_define_curriculum extends profile_define_base {
    /**
     * Adds elements to the form for creating/editing this type of profile field.
     *
     * @param moodleform $form
     */
    public function define_form_specific($form) {
        // Default data: allow selection of a default program by ID.
        $form->addElement('text', 'defaultdata', get_string('profiledefaultdata', 'admin'), 'size="10"');
        $form->setType('defaultdata', PARAM_INT);
        $form->addHelpButton('defaultdata', 'profiledefaultdata', 'profilefield_curriculum');
    }

    /**
     * Validates data for the profile field.
     *
     * @param object $data
     * @param array $files
     * @return array An array of errors, empty if no errors.
     */
    public function define_validate_specific($data, $files) {
        global $DB;
        $err = [];

        // If default data is provided, validate that it corresponds to an enabled program.
        if (!empty($data->defaultdata)) {
            if (!is_numeric($data->defaultdata)) {
                $err['defaultdata'] = get_string('profiledefaultdatainvalid', 'profilefield_curriculum');
            } else {
                $program = $DB->get_record('local_curriculum_programs', ['id' => (int)$data->defaultdata, 'status' => 1]);
                if (!$program) {
                    $err['defaultdata'] = get_string('programnotfound', 'profilefield_curriculum');
                }
            }
        }

        return $err;
    }

    /**
     * Processes data before it is saved.
     *
     * @param array|stdClass $data
     * @return array|stdClass
     */
    public function define_save_preprocess($data) {
        // Ensure defaultdata is clean.
        if (!empty($data->defaultdata)) {
            $data->defaultdata = (int)$data->defaultdata;
        } else {
            $data->defaultdata = '';
        }

        return $data;
    }
}
