# AGENTS.md

**⚠️ Keep this short!**  
This document should be kept up to date but limited to 100 lines. More detailed information about specific components is redirected to their respective folders.

## Project overview
LOOPIS.app is a WordPress Multisite network relying on our custom built WordPress plugins and themes. Every subsite of the network represents a geographic area where users exchange goods locally by posting ads. The mainsite of the network serves as a central hub for all the users and the available subsites.

## General architecture
- All components used in development and testing of LOOPIS.app are located in the monorepo `loopis-app`.
- All the WordPress components deployed to production for LOOPIS.app are located in the folder `wp-content`, mimicking the structure of a WordPress installation.

## Directory structure
```
loopis-app/
├── tests/             # Developer test suite
├── tools/             # Developer tools
└── wp-content/        # WordPress components
    ├── mu-plugins/    # WordPress must-use plugins
    ├── plugins/       # WordPress plugins
    └── themes/        # WordPress themes
```

## More information
- `README.md` files in this repo should provide only a minimal overview of the component.
- `CHANGELOG.md` files in this repo should provide only one-line summaries of major changes in components.
- `AGENTS.md` files in this repo are used to provide more detailed information of components.

## Code style & conventions
- Make changes in the relevant components and keep the code modular and DRY by using helper functions from separate files.
- Prefer WordPress hooks and the established loading patterns. 
- Reuse shared constants from `loopis-constants` rather than hard-coding paths.
- Make sure that shared assets in `loopis-subsite` remains compatible with `loopis-mainsite`.

## WordPress components

### MU-plugins
- **LOOPIS Constants** - Defining shared path/URL constants.
- **LOOPIS Environment** - Defining development environment variables.
- **LOOPIS Log** - Providing more detailed logging for `LOOPIS Config`.

### Plugins
- **LOOPIS Admin** - Customizing the look of the WP Admin area.
- **LOOPIS Config** - Configuring and updating the WP installation and database.
- **LOOPIS Content** - Configuring post types, custom fields and taxonomies.
- **LOOPIS Cronjobs** - Configuring cronjobs.
- **LOOPIS Develooper** - Adding WP Admin tools for develoers.
- **LOOPIS Mailer** - Configuring mail sending and templates.
- **LOOPIS Users** - Configuring user management.
- **LOOPIS Webmaster** - Adding WP Admin tools for webmaster.

### Themes
- **LOOPIS Mainsite** - Providing frontend for mainsite
- **LOOPIS Subsite** - Providing frontend for subsites + shared CSS.

## Setup
Our WordPress plugin `loopis-config` is responsible for the initial configuration of a clean WordPress installation, performing the neccesary database changes and installing our custom components. With new releases of LOOPIS.app this plugin also keeps the configuration updated.  

Create your local installation of LOOPIS.app by following these steps:

### 1. Install WP Local
- Download and install **WP Local** from [https://localwp.com/](https://localwp.com/).
  
### 2. Install WordPress
- Use **WP Local** to install a **WordPress Multisite Network**.

### 3. Install LOOPIS
- Download a .zip of `loopis-config` and install it as a plugin using **WP Admin**.
- Click the new menu item of **LOOPIS Config** in **WP Admin** and click `Install LOOPIS`.

### 4. Setup your workspace
- Run the script `loopis-local-setup.sh` to automatically connect the components in your IDE workspace to the WP Local installation, using symlinks.

## Contribution
- Follow the setup process above.
- See list of requests and issues in our GitHub [Projects](https://github.com/LOOPIS-app/loopis-app/projects).
- Commit your changes to branches named with your initials + the functionality in question (e.g. JH-booking-post-improvements).