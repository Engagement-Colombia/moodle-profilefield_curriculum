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
 * Curriculum profile field.
 *
 * @package    profilefield_curriculum
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/form/autocomplete.php');

/**
 * Class profile_field_curriculum
 *
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class profile_field_curriculum extends profile_field_base {
    /** @var int $datakey The program ID associated with this field. */
    public $datakey;

    /**
     * Constructor method.
     *
     * Pulls out the saved program data if it exists.
     *
     * @param int $fieldid
     * @param int $userid
     * @param object $fielddata
     */
    public function __construct($fieldid = 0, $userid = 0, $fielddata = null) {
        parent::__construct($fieldid, $userid, $fielddata);

        if ($this->data !== null) {
            $this->datakey = $this->data;
        }
    }

    /**
     * Display the data for this field.
     *
     * Overwrites the base class method to show the program name instead of ID.
     *
     * @return string The formatted program name or empty string
     */
    public function display_data() {
        global $DB;

        if (empty($this->datakey)) {
            return '';
        }

        $program = $DB->get_record('local_curriculum_programs', ['id' => $this->datakey]);

        if ($program) {
            return format_string($program->name, true, ['context' => context_system::instance()]);
        }

        return '';
    }

    /**
     * Get list of available programs from local_curriculum_programs table.
     *
     * @return array Array of programs where key is program ID and value is program name.
     */
    private function get_programs() {
        global $DB;

        $programs = [];

        // Add default option if field is required.
        if (empty($this->field->required)) {
            $programs[''] = get_string('choose') . '...';
        }

        // Fetch only enabled programs, sorted by name.
        $records = $DB->get_records(
            'local_curriculum_programs',
            ['status' => 1],
            'name ASC',
            'id, name'
        );

        foreach ($records as $record) {
            $programs[$record->id] = format_string($record->name, true, ['context' => context_system::instance()]);
        }

        return $programs;
    }

    /**
     * Create the code snippet for this field instance.
     *
     * Overwrites the base class method
     *
     * @param moodleform $mform Moodle form instance
     */
    public function edit_field_add($mform) {
        $programs = $this->get_programs();

        $attributes = ['multiple' => false, 'placeholder' => get_string('selectaprogram', 'profilefield_curriculum')];

        $mform->addElement('autocomplete', $this->inputname, format_string($this->field->name), $programs, $attributes);
    }

    /**
     * Set the default value for this field instance.
     *
     * Overwrites the base class method.
     *
     * @param moodleform $mform Moodle form instance
     */
    public function edit_field_set_default($mform) {
        $defaultdata = $this->field->defaultdata;

        if (!empty($defaultdata)) {
            $mform->setDefault($this->inputname, $defaultdata);
        }
    }

    /**
     * The data from the form returns the key.
     *
     * Overwrites base class accessor method.
     *
     * @param mixed $data The value returned from the autocomplete input in the form
     * @param stdClass $datarecord The object that will be used to save the record
     * @return mixed Data or null
     */
    public function edit_save_data_preprocess($data, $datarecord) {
        // If the value is empty, return null to indicate no program selected.
        if (empty($data)) {
            return null;
        }

        // Verify that the program ID exists and is enabled.
        global $DB;
        $program = $DB->get_record('local_curriculum_programs', ['id' => $data, 'status' => 1]);

        if ($program) {
            return $data;
        }

        return null;
    }

    /**
     * When passing the user object to the form class for the edit profile page,
     * we should load the saved program ID.
     *
     * Overwrites the base class method.
     *
     * @param stdClass $user User object.
     */
    public function edit_load_user_data($user) {
        if (!empty($this->datakey)) {
            $user->{$this->inputname} = $this->datakey;
        }
    }

    /**
     * HardFreeze the field if locked.
     *
     * @param moodleform $mform instance of the moodleform class
     */
    public function edit_field_set_locked($mform) {
        global $DB;

        if (!$mform->elementExists($this->inputname)) {
            return;
        }

        if ($this->is_locked() && !has_capability('moodle/user:update', context_system::instance())) {
            $mform->hardFreeze($this->inputname);

            // Display the program name instead of ID.
            if (!empty($this->datakey)) {
                $program = $DB->get_record('local_curriculum_programs', ['id' => $this->datakey]);
                if ($program) {
                    $displaytext = format_string($program->name, true, ['context' => context_system::instance()]);
                } else {
                    $displaytext = '';
                }
            } else {
                $displaytext = '';
            }

            $mform->setConstant($this->inputname, $displaytext);
        }
    }

    /**
     * Convert external data (csv file) from program name to program ID.
     *
     * @param string $value Program name to be converted.
     * @return int|null Program ID or null if not found.
     */
    public function convert_external_data($value) {
        global $DB;

        if (empty($value)) {
            return null;
        }

        if (is_numeric($value)) {
            // If the value is numeric, assume it's an ID and validate it.
            $program = $DB->get_record('local_curriculum_programs', ['id' => (int)$value, 'status' => 1]);
        } else {
            // Try to find program by name.
            $program = $DB->get_record('local_curriculum_programs', ['name' => $value, 'status' => 1]);
        }

        if ($program) {
            return $program->id;
        }

        return null;
    }

    /**
     * Return the field type and null properties.
     *
     * This will be used for validating the data submitted by a user.
     *
     * @return array the param type and null property
     * @since Moodle 3.2
     */
    public function get_field_properties() {
        return [PARAM_INT, NULL_ALLOWED];
    }

    /**
     * Return the field settings suitable to be exported via an external function.
     *
     * @return array all the settings
     */
    public function get_field_config_for_external() {
        return (array) $this->field;
    }
}
