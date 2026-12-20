# Cosw240 Custom Login Form Shortcode

A lightweight WordPress plugin that replaces the default login screen with a styled front-end sign-in form. Using a simple [signin] shortcode, site owners can embed a secure login card with floating labels and a password-visibility toggle anywhere on their website.

**Type:** Plugin,  
**Author:** Ali Havaeji,  
**Course:** COSW 240

## Overview

**Custom Login Form Shortcode** is a lightweight WordPress plugin that lets you embed a custom, modern login form anywhere on your website using the [signin] shortcode. It handles user authentication directly on the front end using WordPress's native security functions, featuring floating input labels, a password-visibility toggle, and automatic redirects back to the current page.
 By default, WordPress sends users to the generic, unbranded `wp-login.php` page, which breaks the visual flow of a website; this plugin solves that by letting users log in seamlessly on the front end with floating labels, a password-visibility toggle, and secure `wp_signon()` authentication. It is built for **site administrators and editors** who want a simple way to place a login card on any page or widget, as well as **site visitors and registered users** who want to sign in smoothly and stay on the exact page they were viewing.

## Features

- **Shortcode Integration (`[signin]`):** Embed a styled login card anywhere —including pages, posts, and widget areas—without touching any code.
- **Interactive Front-End UI:** Includes smooth floating input labels, a show/hide password toggle, and an automatic welcome message for users who are already logged in.
- **Native WordPress Security:** Authenticates users directly on the front end via `wp_signon()`.

## How It Will Work

### For the User

- **Where to Find It in WordPress:** After installing and activating the plugin under **Plugins → Installed Plugins**, it works immediately via the `[signin]` shortcode. Site administrators and editors can place this shortcode inside any page, post, or widget area using the standard WordPress Shortcode block.
- **Settings and Options:** Designed to be lightweight and plug-and-play, the plugin requires zero configuration out of the box. There is no bloated admin settings page to manage—simply drop the `[signin]` shortcode wherever a login form is needed (and optionally override the CSS classes in your theme's customizer if you want to adjust colors or spacing).
- **Front-End Experience:** 
- **For Logged-Out Visitors:** The shortcode renders a centered, modern white login card with a soft drop shadow, a lock icon header, floating labels for **User Name** and **Password**, an eye icon to toggle password visibility, and a vibrant purple submit button.

### Behind the Scenes

- **Shortcode API (`add_shortcode`):** Registers the `[signin]` shortcode to render the HTML, scoped CSS, and JavaScript for the login card—or display a personalized welcome message when `is_user_logged_in()` returns true.
- **Lifecycle Action Hooks (`init`):** Hooks a custom authentication handler into the `init` action to intercept form submissions (`$_POST`) before page headers are sent, ensuring cookies can be set cleanly.
- **Core Authentication & Redirect Functions:** Processes user credentials securely using `wp_signon()`and returns users to their previous page.
- **Asset & Icon Handling:** Loads FontAwesome icons using the WordPress `get_template_directory_uri()` function.

## File Structure

```
cosw240-custom-login-form-shortcode/
├── README.md
├── cosw240-custom-login-form-shortcode.php
└── .gitignore
```
## Alpha Status

### What Works
- **Plugin Activation & Shortcode Registration:** Installs cleanly in WordPress and registers the `[signin]` shortcode for use in posts, pages, and template blocks.
- **Front-End Login UI:** Renders the styled login card with floating labels and a working JavaScript show/hide password visibility toggle.
- **Logged-In State Detection:** Checks `is_user_logged_in()` and swaps the login form for a welcome message when a user is already authenticated.
- **Core Authentication:** Intercepts form submissions on `init` and authenticates credentials natively via `wp_signon()`.

## Project Milestones

- **Milestone 1: Core Plugin & Shortcode UI (In Progress)**
  Create the base plugin file, register the `[signin]` shortcode, and build the login card with floating labels and a show/hide password toggle.
- **Milestone 2: User Login & Redirects (Planned)**
  Hook into `init` to process form submissions using `wp_signon()`, check if a user is already logged in, and redirect them back to the current page.
- **Milestone 3: Security Hardening (Planned)**
  Sanitize user inputs, escape HTML outputs, and switch redirects to `wp_safe_redirect()`.
- **Milestone 4: Inline Error Handling & Asset Enqueuing (Planned)**
  Show wrong-password alerts directly inside the login card instead of `wp_die()`, and move CSS and JavaScript into separate files loaded with `wp_enqueue_scripts`.

## Questions and Challenges

How to load the plugin's CSS, JavaScript, and FontAwesome icons using `wp_enqueue_scripts` *only* on pages where the `[signin]` shortcode is actually present, rather than on every page of the site.

## Resources

[WordPress Plugin Handbook: Shortcodes](https://developer.wordpress.org/plugins/shortcodes/)
##
## Current Status
The hook-based plugin is now in Alpha—core authentication and UI work, and it is ready to install and test.
## Installation
1. Upload the project ZIP through Plugins > Add New > Upload Plugin.
2. Install and activate the plugin.
## Testing
- WordPress version: 7.2
- Plugin activates without errors.
* Simply search shortcode in the editor block inserter, choose it and then add the shortcode, `[signin]` to a template, page or post.
## Next Milestone
* Inline Error Handling & Asset Enqueuing (Planned)  
Show wrong-password alerts directly inside the login card instead of `wp_die()`, and move CSS and JavaScript into separate files loaded with `wp_enqueue_scripts`.

