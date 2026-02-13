# Curriculum Profile Field Plugin

A Moodle user profile field plugin that allows users to select curriculum programs from the local_curriculum component.

## Requirements

- Moodle 4.5 or higher
- local_curriculum plugin (version 2026020800 or higher)

## Installation

1. Place this plugin in `/user/profile/field/curriculum/`
2. Visit Moodle administration site notifications page
3. The plugin will be automatically installed

## Configuration

1. Go to Site Administration > Users > Profile Fields
2. Create or edit a profile field and select "Curriculum" as the field type
3. Configure the field properties:
   - Name: Display name for the field
   - Required: Whether selection is mandatory
   - Default data: Default program ID to select
   - Lock status: Lock the field for regular users

## Usage

### For Users

When editing their profile, users will see an autocomplete field where they can:
- Type to search programs by name
- Select from the filtered list
- Clear the selection if the field is not required

### For Administrators

The field automatically:
- Lists only enabled programs from local_curriculum_programs
- Validates program existence when saving user data
- Displays the program name (not ID) to locked users
- Supports bulk import/export via CSV


## About
* **Developed by:** David Herney - david dot herney at gmail dot com
* **GIT:** https://github.com/Engagement-Colombia/moodle-profilefield_curriculum
* **Powered by:** [BambuCo](https://bambuco.co) - [Engagement](https://engagement.com.co/)

## License
GNU/GPL