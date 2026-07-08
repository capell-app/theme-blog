# Blog

<!-- prettier-ignore-start -->

Print-voice serif typography, a generous measure, nothing shouting. Blog is for essayists and journals where the words are the design — long-form reading first, chrome second.

![The Blog homepage: a serif masthead above a single column of essay teasers, each with its date and standfirst, on a warm paper-white page.](screenshots/blog-homepage.png)

## Put it on your site

```bash
composer require capell-app/theme-blog
```

Then, in the admin:

1. Open **System → Themes**. Blog appears as an installed package definition.
2. Choose **Create theme** to turn that definition into a theme record you can edit.
3. Choose **Preview**, pick the site, page, and preset you want to see, and open it in a new tab. Nothing on the live site has changed yet.
4. When you are happy, choose **Apply theme**. Set **Activation scope** to **Global** to change the default theme for every site without its own override, or to **Selected sites** to change only the sites you name.

Applying a theme refreshes the frontend cache keys for the sites it affects, so the change shows immediately.

### Start from the demo content

To get the pages below rather than an empty site:

```bash
php artisan capell:theme-blog-demo
```

The command takes `--url`, `--languages`, and `--sites`, so you can seed one site or a whole multilingual set.

## The pages you get

### The essay

The reason to choose Blog. One column, a measure tuned for sustained reading, and headings that step down without shouting.

![A Blog article page: a single narrow column of serif body text under a large headline and byline, with wide margins either side.](screenshots/blog-detail.png)

### Essays index

Reverse-chronological. Dates sit quietly in the margin rather than in a badge, so the page reads as a table of contents instead of a feed.

![The Blog essays index: a vertical list of essay titles with dates set in the left margin.](screenshots/blog-essays.png)

### Archive

Everything, grouped by year — for when the index gets too long to scroll.

![The Blog archive page: essays grouped under year headings in a compact list.](screenshots/blog-archive.png)

### Directory

For journals that publish more than one author or section.

![The Blog directory page: contributor and section entries in a restrained grid.](screenshots/blog-directory.png)

### About and contact

Both pages stay in the reading voice rather than switching to a marketing one.

![The Blog about page: a long biographical column set in the same serif measure as an essay.](screenshots/blog-about.png)

![The Blog contact page: a short form with serif labels, matching the reading pages rather than standing apart from them.](screenshots/blog-contact.png)

## On a phone

The measure narrows and the masthead collapses to the journal name. The type scale does not shrink to the point where the essay stops being readable.

![The Blog homepage on a phone: the essay list in one narrow column, masthead reduced to the journal name.](screenshots/blog-homepage-mobile.png)

## Before you install

Blog extends the **Foundation** theme (`default`) rather than replacing it, and needs these packages present:

- `capell-app/core`
- `capell-app/theme-foundation`
- `capell-app/frontend`

Composer pulls them in for you. Blog declares no conflicts with other packages.

Colours, fonts, and spacing are Theme Studio tokens, so you can change them under **Customize** without editing a Blade file.

---

For the package boundary, runtime surfaces, and troubleshooting, see the [package README](../README.md).

<!-- prettier-ignore-end -->
