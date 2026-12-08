# AGENTS.md

**⚠️ Keep this short!**. 
This document should be kept up to date but limited to 100 lines. More detailed information about specific components is redirected to their respective folders.

## Project overview
LOOPIS.app is a WordPress Multisite network relying on our custom built WordPress plugins and themes. Every subsite of the network represents a geographic area where users exchange goods locally by posting ads. The mainsite of the network serves as a central hub for all the users and the available subsites.

## Architecture
- All components used for developing and running LOOPIS.app are located in the monorepo `loopis-app`.
- The WordPress components used in production are located in the folder `wp-content`, mimicing the structure of a WordPress installation.
- Our WordPress plugin `LOOPIS Config` is responsible for the initial configuration of a clean WordPress installation, performing the neccesary database changes and installing our custom components. With new releases the plugin keeps the configuration updated.

## Directory structure
```
loopis-app/
├── scripts/           # Developer scripts
├── tests/             # Test suite
└── wp-content/        # WordPress components
    ├── mu-plugins/    # Must-use plugins (load early)
    ├── plugins/       # Regular plugins
    └── themes/        # WordPress themes
```

## More information
- README.md files should provide only a minimal overview for components and folders.
- CHANGELOG.md files should provide a short summary of changes.
- AGENTS.md files can be added to provide more detailed information.

## Code style & conventions
- Make changes in the relevant components and keep them modular and DRY.
- Prefer WordPress hooks and the established loading patterns. 
- Reuse shared constants `LOOPIS Constants` rather than hard-coding paths.
- Make sure that shared assets in `LOOPIS Subsite` remains compatible with `LOOPIS Mainsite`.

## Components
### Plugins
- **LOOPIS Admin** - Customizing the look of the WP Admin area.
- **LOOPIS Config** - Configuring and updating the WP installation and database.
- **LOOPIS Content** - Configuring post types, custom fields and taxonomies.
- **LOOPIS Cronjobs** - Configuring cronjobs.
- **LOOPIS Develooper** - Adding WP Admin tools for develoers.
- **LOOPIS Mailer** - Configuring mail sending and templates.
- **LOOPIS Users** - Configuring user management.
- **LOOPIS Webmaster** - Adding WP Admin tools for webmaster.

### MU-plugins
- **LOOPIS Constants** - Providing constants for path/URL.
- **LOOPIS Environment** - Defining variables for development purposes.
- **LOOPIS Log** - Providing more detailed logging for `LOOPIS Config`.

### Themes
- **LOOPIS Mainsite** - Providing frontend for mainsite
- **LOOPIS Subsite** - Providing frontend for subsites + shared CSS.

## Setup
### 1. Install WP Local
- Download and install **WP Local** from [https://localwp.com/](https://localwp.com/).
  
### 2. Install WordPress
- Use WP Local to install a **WordPress Multisite Network**.

### 3. Install LOOPIS
- Install our WordPress plugin **LOOPIS Config** for configuring the WordPress installation and database.

### 4. Setup your workspace
- Run the script `loopis-local-setup.sh` for automatically connecting the components in your workspace to the WP Local installation, using symlinks.

## Contribute
- Follow the setup process above and start building.
- Commit your changes to branches named with your initials + the functionality in question (e.g. JH-booking-post-improvements)