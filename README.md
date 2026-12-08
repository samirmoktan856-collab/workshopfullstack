# StudyNest – Student Learning Resource Platform (Week 1 Workshop)

A responsive learning platform built with **HTML and CSS only** (no JavaScript).

Open `index.html` in any browser to view it.

## Folder structure

```
week1/
├── index.html            ← the web page
├── css/
│   └── style.css         ← all the styling (mobile first, with comments)
├── images/               ← logo, illustrations, diagrams, video poster
└── media/
    ├── html-basics.mp4   ← video lesson (used by <video>)
    └── focus-music.mp3   ← study music (used by <audio>)
```

All images, the video and the music were made just for this project, so there are no copyright issues.

## Where each requirement is met

| # | Requirement | Where to find it |
|---|-------------|------------------|
| 1 | Header with branding | `<header class="site-header">`: logo + "StudyNest" name |
| 1 | Navigation menu | `<nav class="main-nav">`: 7 links to page sections |
| 1 | Main content, multiple sections | `<main>`: Home, Courses, Learning Path, Tutorials, Study Tools, Resources, FAQ |
| 1 | Sidebar | `<aside class="sidebar">`: announcements, deadlines, tip, quick links |
| 1 | Footer | `<footer class="site-footer">` |
| 1 | Semantic elements | header, nav, main, section, article, aside, footer, figure, figcaption (plus time, address, blockquote, details) |
| 2 | Links to sections | Nav links such as `href="#courses"` jump to `id="courses"` |
| 2 | Headings and paragraphs | h1 → h4 used in order, with paragraphs throughout |
| 2 | Lists | `ul` (cards, resources), `ol` (learning path, Pomodoro), `dl` (semantic terms) |
| 2 | Links to resources | Course buttons and the Resources section (MDN, freeCodeCamp, etc.) |
| 3 | Images with alt text | 9 images, each with a descriptive `alt` |
| 3 | figure + figcaption | Figure 1 (page layout) and Figure 2 (box model) |
| 3 | `<video controls>` | Tutorials section: "HTML Basics in 60 Seconds" |
| 3 | `<audio controls>` | Study Tools section: "Calm Study Beats" |
| 4 | Flexbox | Header, nav, hero, cards, learning path, tips, sidebar. Uses `flex-direction`, `justify-content`, `align-items`, `gap`, `flex-wrap` |
| 5 | CSS Grid | Page layout (main + sidebar), course cards, resources, footer, video lesson, term list |
| 5 | Grid spanning / placement | `.featured { grid-column: span 2; }`, `.footer-bottom { grid-column: 1 / -1; }`, `main { grid-column: 1; }`, `.sidebar { grid-column: 2; }` |
| 6 | Responsive (media queries) | Bottom of `style.css`: phone (default), tablet `min-width: 768px`, desktop `min-width: 1024px` |
| 7 | Styling | Colour variables, typography, padding/margins, borders, `object-fit` image sizing, hover effects on links, buttons and cards |

### What changes at each screen size

| | Phone (< 768px) | Tablet (768px+) | Desktop (1024px+) |
|---|---|---|---|
| Header | Logo above menu, centred | Same | Logo left, menu right, sticky |
| Hero | Text above image | Side by side | Side by side |
| Courses | 1 column | 2 columns, featured spans 2 | 3 columns, featured spans 2 |
| Learning path | Stacked | 3 per row | 3 per row |
| Sidebar | Below content, stacked | Below content, 2 × 2 grid | Right-hand column |
| Footer | 1 column | 2 columns | 4 columns |

## Deploy to the college server

From inside this folder on your laptop:

```bash
scp -P 50222 -r . <your_username>@fullstack.fmc.edu.np:~/workshops/week1/
```

## Push to GitHub (week1 branch)

1. Create an empty repository on GitHub (for example `workshops`).
2. In this folder, run:

```bash
git init
git checkout -b week1
git add .
git commit -m "Week 1 workshop: Student Learning Resource Platform"
git remote add origin https://github.com/<your-github-username>/workshops.git
git push -u origin week1
```
