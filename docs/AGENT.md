# The documentation site: notes for agents

- The site is built with the Phalcon docs kit (`@phalcon/docs-kit`, a folder of
  phalcon/assets). Read its README before a change: it lists the files of a
  site and the `docs-kit` commands.
- Change only the values (`src/lib/site.mjs`), the pages
  (`src/content/docs-<version>/`) and the sidebars (`src/sidebar/<version>.mjs`).
  A change of a component, a layout, a style or a script belongs in the kit.
- Do not edit the generated files (`src/components.ts`, `src/content.config.ts`,
  `src/versions.generated.mjs`, `src/pages/`, the changelog pages): git ignores
  them, and `docs-kit register` and `docs-kit changelog` write them.
- Do not edit the synced files (`astro.config.ts`, `tsconfig.json`,
  `pnpm-workspace.yaml`, `nimbus.json`, `serve`): `docs-kit sync` writes them.
- No tools on the host: the Node commands run in the `phalcon-docs` image, with
  `TMPDIR` in a folder of the repository.
- Write the pages with these rules:
  - Give each page a `title` and a `description` in its frontmatter. The
    layout writes the `title` as the H1 of the page, so the body has no H1. The
    `description` is the description of the page for search engines and link
    previews.
  - Use only the MDX components of the kit, with no import: `Aside`, `Card`,
    `CardGrid`, `PackageManagers`, `Render`, `Sponsors`, `Step`, `Steps`,
    `TabItem` and `Tabs`.
  - Escape a bare `<` in MDX: `<` before an uppercase letter or a word that is
    not an HTML tag starts a component. Write `&lt;`, or put the text in a code
    span or a code block.
  - Add a new page to its sidebar too: a page that no sidebar lists is built,
    but has no link.
  - The heading ids come from `github-slugger`: a new heading text changes its
    anchor and breaks the links to it. `pnpm lint:docs` does not check anchors:
    before you change a heading, search the pages for `#<old-id>`.
  - A link stays in its version (`/<version>/<page>`). From the other sites, a
    link to the documentation of the Phalcon framework goes to
    `https://docs.phalcon.io/latest/<page>`.
