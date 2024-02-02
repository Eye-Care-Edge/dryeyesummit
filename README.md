# WordPress Pantheon Starter

A DevOps starter repo for Pantheon with full-blown Docksal. After installation, you will need to add your theme in `web/wp-content/themes/custom`.

If you are looking for the WP Engine Starter, it lives here: [WP Engine Starter](https://github.com/kanopi/wp-wpengine-starter)

## DevOps steps and files to set up (delete this block once your project is set up in the new repo)

This repo contains the necessary DevOps files for a Pantheon Composer-based WordPress site.

1. Create a `Empty Wordpress` project in Pantheon
	* Enable Redis (pretty much every time) and Solr as necessary
1. Update the machine name in Docksal to the new Pantheon project
	* `docksal.env` updates to be project-specific
	* `vhost-overrides.conf` update machine name
1. Set up your custom theme
  * Update `.phpcs.xml.dist` to be project specific.
    * `MACHINE_NAME`, `THEME`, `CUSTOM_PLUGIN`
1. `fin init`
1. Update CircleCI `config.yml` to have the Pantheon machine name and paths to your theme
	* This assumes you're using Kanopi Pack
    * There are a couple of paths in the cache restore/save steps that are not able to use variables so those need to be updated.
1. Export the DB from Docksal and import to the Pantheon `dev` environment through Pantheon dashboard.
1. Set up the CircleCI project
	* Only build on PRs
	* Cancel redundant builds
	* Add automated updates trigger
1. Finalize repo
	* Create a GitHub team for the client and associate with the project's repo. Add the developers that will be working with
	  this client.
	* Squash merges only
	* The default `main` branch needs push protection. AKA, require PRs and status checks (PHPCS, Lighthouse)

Pantheon `dev` environment should have your code and initial content now. Happy dev'ing.

## Important URLs

* [Production]()
* [Development]()
* [GitHub Repo]()
* [GitHub Team]()
* [Teamwork Dashboard]()
* [CircleCI]()
* [Pantheon Dashboard]()

## Setup instructions

### Step #1: Docksal environment setup

**This is a one-time setup - skip this if you already have a working Docksal environment.**

Follow [Docksal install instructions](https://docs.docksal.io/getting-started/setup/)

### Step #2: Project setup

1. Clone this repo into your Projects directory

    ```
    git clone https://github.com/kanopi/REPO_NAME.git 
    cd REPO_NAME
    ```

2. Add your SSH key to the container.

   `fin ssh-key add`

3. Ensure that you have created a Pantheon Machine token, and set it up globally (if you have not already). Replace XXXX
   with your machine token, and run the following command in Terminal.

   Instructions for setting up a token can be found here: https://pantheon.io/docs/machine-tokens

   Note: The UI has changed slightly since the above article was written. You'll find `Machine Tokens` by clicking on
   your user avatar and choosing `Personal Settings`. From there you can follow the rest of the article above to create
   a token.

   If you receive an error that PHP is missing, you need to install it. Homebrew is the easiest
   option `brew install php`

   `fin config set --global SECRET_TERMINUS_TOKEN=XXXX`

4. Install makecert for your OS **This step is NOT optional**.
   You can use Homebrew (MacOS) or Chocolatey (Windows).

   On macOS, use Homebrew and install `mkcert` with the following command:

   `brew install mkcert`

   If you use Firefox, run this additional command:

   `brew install nss`

   Once `mkcert` is installed, you must ensure the certificate is locally trusted by running `mkcert -install`

5. Initialize the site by running `fin init`

## Importing Database

The `fin refresh` command uses `fin pull`. If you have not already, ensure that you have the pull command installed
globally by running the following _before_ initializing the site:

`fin addon install --global pull`

## Image Proxy

Images are proxied from the Pantheon server. As we are using the Pantheon stack, we will need to change the URL
in `.docksal/etc/nginx/vhost-overrides.conf`. By default, this will read from the DEV URL. However, if you need to pull
from a multi-dev, or TEST database, change the URL appropriately in the .conf file, and then make sure to
run `fin restart`.

NOTE: If you need to temporarily disable the proxy, comment out the contents
of `.docksal/etc/nginx/vhost-overrides.conf` as well as the web section in `.docksal/docksal.yml`, then restart the
project (`fin restart`). Make sure to revert these changes and do not commit them.

### Accessing the Database

If you need to access the database, you should add the sequelace addon globally, by running the following command. This
will require having [Sequel Ace](https://apps.apple.com/us/app/sequel-ace/id1518036000?mt=12) installed on your local machine.

`fin addon install --global sequelace`

Then, by using `fin sequelace` you will be able to view the database.

## Pantheon Logs

The `download_logs.sh` script under `scripts/pantheon` downloads [the logs](https://docs.pantheon.io/guides/logs-pantheon#available-logs) from Pantheon for any specified environment.

This script is helpful if you need to review the slow queries or errors on Pantheon. To do so, change the `SITE_UUID` variable with the site UUID found in the dashboard URL of your project on Pantheon.

## Composer - Core and Contributed Plugins

This project uses Composer to install WordPress Core and plugins found in wpackagist. If new plugins need to be
installed, please reference the package from [WPPackagist](https://wpackagist.org/), and install by running the
following command via Terminal in the **project root**, replacing the [packagename] with what is from WPPackagist:

`composer require wpackagist-plugin/[packagename]`

Once it is time to update Core, run the following command via Terminal in the **project root**. Change the version
number for whatever you are updating to. **DO NOT COMMIT ANY CORE FILES EXCEPT FOR wp-config.php TO THE REPO**

`johnpbloch/wordpress-core:[versionno]`

## Premium Plugins

Premium plugins are to be installed via Composer. Please refer to the [Kanopi WordPress Core and Plugin Policy](https://intranet.kanopi.com/departments/technology/resources/wordpress_core_and_plugins_installation_policy).

### ACF

`wpengine/advanced-custom-fields-pro`

**Locally**
You will need an `auth.json` file to be able to install and maintain the package. We do not want this file
to be tracked in the repo for security reasons. Please follow the steps here: https://www.advancedcustomfields.com/resources/installing-acf-pro-with-composer/

**CircleCI**
The `ACF_USERNAME` variable is currently the Kanopi variable. If you are using this repo to build a client site,
you will need to replace it with an `ACF_CLIENT_USER` variable set on CircleCI. Make sure to change it in the `config.yml` as well. You will also need to
set up the `ACF_PROD_URL` variable on CircleCI with the Production link of your site.

_Insert list of Premium Plugins here_

## WP-CFM

WP-CFM is a plugin that will allow for configuration management within WordPress. We have set up Quicksilver hooks to
automatically import configurations upon multi-dev generation, deployments, and database cloning. To review the
configuration, go to Settings->WP-CFM once logged in.

### Active Plugins

Active plugins are tracked within WP-CFM. If you are adding a new plugin, and wish to have it automatically updated
within the database, follow the following steps. **THIS IS CRUCIAL**

1. Activate necessary plugin(s)
2. Go to Settings->WP-CFM
3. Go to the row that says "Active Plugins", and click the button that says "Push"
4. Commit your code, and verify that upon landing on the multi-dev, the plugin is activated.

## Theme

The following documentation takes for granted your theme is running on Kanopi Pack.

### Asset Compiling

Kanopi Pack is used in the site theme, utilizing Webpack Dev Server with hot module reload (HMR) for enabled components,
to compile JavaScript, TypeScript, and CSS via PostCSS.

Docksal is configured to serve Webpack Dev Server on the `cli` service, and offers via a proxy to development machines
at `https://theme-assets.[DOCKSAL VIRTUAL HOST]`. For convenience, access this from the CLI at `fin open kanopi-pack`.

Kanopi Pack/Webpack is implemented in PHP applications using Kanopi Pack Asset Loader. The Dev Server configuration
requires a PHP constant named `KANOPI_DEVELOPMENT_ASSET_URL` to set up the proxy URL. This is set in the templated
WordPress configuration file at `.docksal/etc/config/wp-config-local.php`
to `https://theme-assets.[DOCKSAL VIRTUAL HOST]`.

If you want to test the production build, you can comment out this constant, run the `fin production` CLI command,
and reload the site.

### SVG Processing

In order to change the Color and/or Size of SVGs, and provide a maintainable, performant, and flexible method to load
SVGs, Kanopi Pack is set up to enable inline processing for SVGs.

Inline processing puts the full URL-encoded content of the SVG in the output CSS file. It is an alternative to loading
and directly
outputting the SVG into content via PHP.

This approach has the following advantages:

- SVGs, especially those used more than once, are included only once, minimizing download sizes.
- The file contents are only loaded once, at build time, versus in PHP/server-side requiring a file read on page build
- Include any number of Node Icon/SVG libraries, selectively use SVGs from them, and the deployed site only contains
  the used icons.

The only significant downsides are:

- Unable to configure `stroke` for the SVGs; this is not a common use case for us, if needed, make a one off copy of an
  icon.
- It is up to implementing developers to, by convention, choose which icons are Global, and which are scoped to
  individual components.

#### Current Implementation/Convention

- If an icon is structural, i.e. in the header or footer, include it in the `:root` variable definition
- If an icon is only used in a single block, include it as a locally scoped CSS variable
- In HTML markup, add an icon element, for instance `<span class="icon icon-caret"></span>`, and use a class to style
- The implemented class uses `mask-image` of the asset URL and `mask-size: contain`, then it can be sized and colored (
  via `background-color`)

For example, say you are using Bootstrap Icons.

- Install the package as a Dev dependency: `fin npm i bootstrap-icons -D`
- Add a property for an icon, say the Twitter/X icon to `variables.css`

	```css
  :root {
  	...
  	--struts-x-icon: url('bootstrap-icons/icons/twitter-x.svg');
  	...
  }
 	```

- Add the image to a class, for instance, `icon-x`:

	```css
  .icon-x {
  	mask-image: var(--struts-x-icon);
  }
	```

- Add this class to the supporting DOM element and the `is-icon` class, then set display and size. There are some mixins
  set up to help with sizing.


### Important Notes

- The `{THEME_PATH}/assets/dist` folder is not supposed to be committed to the repository. The deployment CI
  process will compile the current assets and deploy them to the appropriate environments.
- The Docksal Virtual Host is based on what you name your folder locally, if the folder is `/Users/me/Project/name-of-repo`,
  the Virtual Host is `name-of-repo.docksal.site`.

## Docksal Commands

### Site Specific

| Command                               | Description                                                                                                                |
|---------------------------------------|----------------------------------------------------------------------------------------------------------------------------|
| `fin activate-theme`                  | Activates the base theme for the main site                                                                                 |
| `fin code-fix`                        | Runs PHPCBF on the whole project using the projects configuration file `.phpcs.xml.dist`, independent of current directory |
| `fin code-sniff`                      | Runs PHPCS on the whole project using the projects configuration file `.phpcs.xml.dist`, independent of current directory  |
| `fin composer phpcbf`                 | The command run by `fin code-fix`, though it must be run in the root project directory                                     |
| `fin composer phpcs`                  | The command run by `fin code-sniff`, though it must be run in the root project directory                                   |
| `fin development`                     | Starts the KanopiPack development server for local JS/CSS development                                                      |
| `fin development check-configuration` | Shows the Kanopi Pack development server configuration used by Webpack                                                     |
| `fin init`                            | Initializes the project. This _will_ reset your database using `fin refresh`, so use with caution                          |
| `fin init-https`                      | Creates local SSL certificate to run the site on HTTPS. Requires `mkcert` on the host machine. Run on `fin init-site`      |
| `fin init-lefthook`                   | Installs Lefthook on the host machine and adds hooks in `lefthook.yml`. Run on `fin init-site`                             |
| `fin init-theme-assets`               | Sets up KanopiPack compilation.                                                                                            |
| `fin open <service>`                  | Quick links to open the local WP Admin (no <service>) or Kanopi Pack (<service> of `kanopi-pack`) in your default browser  |
| `fin production`                      | Builds the Kanopi Pack production bundle, i.e. what is shown in production                                                 |
| `fin refresh`                         | Pulls database from Pantheon and runs a search and replace                                                                 |
| `fin production check-configuration`  | Shows the Kanopi Pack production configuration used by Webpack                                                             |
| `fin restore-admin-user`              | Restores the admin username/password defined in `docksal.env`                                                              |
| `fin scaffold-site`                   | Resets application permissions and (re)installs local WP config to default settings . Run on `fin init-site`               |

### General

| Command               | Description                                                                                      |
|-----------------------|--------------------------------------------------------------------------------------------------|
| `fin project start`   | Starts up the project.                                                                           |
| `fin project restart` | Restarts the project. Useful if toggling xDebug on/off.                                          |
| `fin project stop`    | Stops the project. Useful if you are running multiple containers and need to conserve resources. |
