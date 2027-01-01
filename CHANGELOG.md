# Changelog

## Unreleased

- A button may write an email (`mailto:`) or ring a number (`tel:`). With one of those the whole block could not be saved.
- The sections of the magazine theme ask for the heading, text and buttons they show, and for a picture only in the hero. What was typed there before went nowhere.
- A picture chosen for the hero is the one visitors see, and an uploaded cover also shows on a site without https.
- With Privacy Centre, the **Cookie settings** link stands with the legal links at the foot of the page.
- The whole page has one ground, light and dark: the header, the opening, the text, the search page and the footer. With **Midnight Edition** the header, the opening and the footer were white around a dark page. A page colour you chose stays.
- A click on the picture of the lead story, a story, a topic or a writer opens the page its title leads to. Needs Layout Builder 1.0.68 or later.
- In the menu on a phone the page one is on is told by its colour and weight.
- The header stays on one line with a long name or long menu words. What does not fit goes into the menu, the button too.
- Requires Theme Foundation 1.0.67 or later, which has a class this theme uses.
- The sections of Blog follow the site's own light and dark button. Before, they followed only the setting of the device, so the header and footer turned dark and the page between them stayed white.
- A long email or web address in the footer goes onto the next line after an @, a dot or a slash. It ran into the column beside it.
- The contents of an issue stand on the pale tint and the topics on the paper, so the pictures of the front page have more than one background.
- **Primary colour** is no longer in the colours window of the visual editor. No part of Blog uses it. What is stored for it stays.
- The cover of an issue shows in its form as the picture, with **Replace**. Its caption is under **More about this picture**.
- The suggestions on an error page line up with the rest of the page. They could touch the edge of the window.
- Page widgets take Blog's own colours, so they can be read in light and dark.
- The Spacing choice "airy" in Theme Studio gives sections more room. The layout choice "full-bleed" lets a section use the whole width. Both did nothing before, and the overlay choice, which has no use here, is gone.
- Blog now looks like a printed magazine: a lead story with its picture, the other essays in three columns, a quote on a dark band, topics, the contents of the issue beside its cover, the writers and a fuller footer. Sites that use Blog take on the new look; their words, pictures and pages stay as they are.
- An article shows its writer, date, reading time, issue and topic. Type them in the Hero section, or leave them empty: the date and the reading time then come from the page.
- The Hero section has an Article and a Page variant. The content list has a Grid variant.
- A picture inside an article keeps the shape its owner gave it. Only the picture of the page itself is cropped.
- Links and buttons stay readable whatever accent colour you pick.
- Requires Layout Builder 1.0.67 or later, which draws the fields of this theme's sections.
- On a phone the menu opens from a button, beside the Subscribe button.
- The demo is a small magazine of six essays with their full text and free photographs.
- The demo wording has no em dashes.
- A drop cap no longer runs into the next heading, and a text under three lines goes without one. The article list prints its dates in your site's own date format.
- The links of the demo work on a site that stands under a path, such as `example.test/shop`, and in each language. They led to the root of the domain, where there was no page. A demo that is installed already keeps its old links; install the demo on a new site to get the new ones.
- Running the demo again keeps what you changed. Each site now has demo sections of its own, so an edit on one site no longer shows on another, and a second run refreshes only the sections, pages and layouts that nobody has touched. At its end the command says how many it left alone. Demos installed before this version stay as they are.
- Demo pages are named by their own title. The site name stood in every page title, and Capell adds it to the browser title already.
- The subscription panel shows its plans and no form when Newsletter is absent, and the demo pages speak to the reader.
- The theme's own styles work as soon as it is applied, without building the front end again, and the site's own stylesheet stays linked.
- The reading-position menu follows the page as it scrolls. Its script was never loaded.

## 0.0.x-dev

- Initial Blog theme package.
