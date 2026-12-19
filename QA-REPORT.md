# birunix.com QA report — 19 December 2026

Every published URL in the sitemap (26 pages and posts, plus the 3 pages added today) was checked at desktop (1280px) and phone (390px) widths, in Chrome, logged in.

## Results after fixes

| Check | Result |
|---|---|
| Horizontal scroll / content wider than the screen | None on any page, desktop or phone |
| Broken images | None |
| Images without alt text | None |
| One H1 per page | Yes, every page |
| Internal links (all pages, menus, footer) | 29 unique internal links, all return 200 with no redirects |
| JavaScript errors | None from the site. Chrome logs a harmless view-transition notice when moving between pages |
| Scroll reveal animations | Every section fades in when it scrolls into view, including after fast scrolling and jump links |
| Booking widget (/get-started/) on phone | Days, times and "Show all times" work; fits the screen |

## Issues found and fixed

| # | Issue | Fix |
|---|---|---|
| 1 | Case studies used the plain default WordPress layout (white page, pink links, default table) | Rebuilt all 5 in the site's blog design: dark hero, "At a glance" box, table of contents, FAQ accordion, CTA and "More case studies" cards. Structured data kept |
| 2 | Case studies boxed at 1140px while blog posts run full width | Layout snippet makes them full width |
| 3 | Blog summary boxes: the first bold phrase in each bullet showed as a small blue uppercase label | CSS selector narrowed to the box's own label (`.tldr>b:first-child`) |
| 4 | Footer "Mobile Apps" and "AI Integration" opened SVG icon files; "Development" and "Web Design" redirected | All four point straight at `/services/...` pages |
| 5 | Footer "Privacy Policy" and "Terms of Service" were plain text, and the privacy page was in the trash | New Privacy Policy and Terms of Service pages in the site design, linked from the footer, set as WordPress's privacy page |
| 6 | /category/case-studies/ was an unstyled list | New /case-studies/ page in the site design; the category address forwards to it |
| 7 | The live chat told visitors "The AI assistant is not connected yet" | Old Birunix Assistant deactivated. The new Gemini chat stays hidden until its API key is saved |
| 8 | The new chat plugin was white and purple on a dark site | Restyled to the site's colours and font (v1.0.3) |
| 9 | The chat button would cover the footer's last row, and on phones the robot mascot | Footer gets bottom padding when the chat is on; the mascot moves up on phones |
| 10 | On phones the robot's speech bubble covered page text (homepage intro, case study contents) | Speech bubble hidden below 900px; the robot stays |
| 11 | Case studies and the new pages also printed the theme's post title as a hidden second H1 | New "Birunix Site Tweaks" plugin stops the theme title on pages built with the site design; each page has one H1 |

## Needs the owner

- Gemini API key: Settings → Birunix AI Chat, then Save. The chat appears automatically.
- Elementor editor does not finish loading on this server (no Elementor scripts are sent to the editor page). Ask the host to check the PHP error log for `post.php?action=elementor`. The live site is not affected.
- Cal.com: the booking event's public title is "Meeting for some outcome!". Rename it in Cal.com.
- Legal pages are plain-language drafts. Have them reviewed for your markets (EU, Saudi Arabia, Pakistan).
