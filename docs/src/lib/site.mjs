/**
 * The values of the site. The docs kit reads them (the nimbus config, the
 * banners, the version picker, the web app manifest, the social cards and
 * their checks, the changelog pages). This file has values only.
 */

/** The name of the docs (the nimbus `title`). */
export const SITE_TITLE = "Phalcon Cop";

/** The description of the docs (the nimbus `description`). A page can have its own. */
export const SITE_DESCRIPTION = "A parser of the arguments and the options of a command line, for PHP.";

/** The name of the web app manifest: the site part only, so that a home screen does not cut it. */
export const SITE_SHORT_NAME = "Cop";

/** The address of the site. */
export const SITE_URL = "https://cop.phalcon.io";

/** The repository of the site: the GitHub link of the nav and the address of the social cards. */
export const REPOSITORY = "https://github.com/phalcon/cli-options-parser";

/** The alternative text of the social image. */
export const SOCIAL_IMAGE_ALT = "Phalcon CLI Options Parser documentation preview";

/** A GA4 measurement id, or empty for no analytics. */
export const GOOGLE_ANALYTICS_ID = "";

/** The texts of the social cards; the title and the tagline are the ones of the site card (og.png). */
export const CARD = {
  kicker: "Phalcon · CLI Options Parser",
  pills: ["cop.phalcon.io"],
  text: "The documentation of Phalcon CLI Options Parser.",
  title: "cli-options-parser",
  tagline: "arguments and options, parsed.",
};

/** The stable releases, newest first. The first one is where `/` and `/latest/` lead. */
export const STABLE_VERSIONS = ["2.0"];

/** Versions that are published but not stable yet, with their tag. */
export const PRERELEASES = { "3.0": "in development" };

/** Versions that are no longer maintained. */
export const DEPRECATED = ["1.3"];

/** The changelog of the repository (paths from the repository root, newest first). */
export const CHANGELOG = {
  repository: "https://github.com/phalcon/cli-options-parser",
  branch: "master",
  files: ["CHANGELOG.md"],
};
