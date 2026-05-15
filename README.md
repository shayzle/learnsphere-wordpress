# LearnSphere

An e-learning platform built with WordPress, developed as a binome school project at Epitech Web@cadémie Paris.

LearnSphere lets users browse online courses and test their knowledge through interactive quizzes. The platform is built on a custom WordPress theme and a custom-built quiz plugin. All content (courses and quizzes) is manageable by the client through the WordPress admin interface, without any technical knowledge required.

#### Live site: http://learnsphere-site.great-site.net/

#### WordPress admin: http://learnsphere-site.great-site.net/wp-admin/

#### School repository: https://github.com/EpitechWebAcademiePromo2027/W-CMS-200-PAR-2-1-learnsphere-13

---

## Features

### General layout

All pages share a consistent layout with:
- a header containing the site logo, a navigation menu (Accueil, Cours, Quiz, Contact), and links to LearnSphere's Facebook and Instagram pages
- a footer containing a newsletter signup form and a copyright notice

### Home page

- Hero section with a tagline
- "Nos derniers cours" section displaying the 5 most recently published courses, with a "Voir tous les cours" button
- "Nos derniers quiz" section displaying the 5 most recently published quizzes, with a "Voir tous les quiz" button

### Course list page

- Full paginated list of courses
- Search field
- Filters by difficulty, category, and sort order (newest / oldest first)
- Each course card links to its individual page

### Individual course page

Each course displays:
- illustration image
- course name
- difficulty level (facile, moyen, difficile)
- category (Informatique, Langue, Marketing, Design, Entreprise)
- publication date
- full course content on a single page
- a comment section : no account required to leave a comment

### Quiz list page

- Full paginated list of quizzes
- Search field
- Filters by difficulty, category, and sort order

### Individual quiz page

Each quiz displays:
- illustration image
- quiz name
- difficulty level and category
- publication date
- the quiz itself: a series of questions each with a text, an optional image, and 2 to 5 answer choices (one correct answer)

The user completes all questions and clicks a submit button to get their score and a detailed correction. Scores are not saved.

### Contact page

- Contact form with Name, Email, and Message fields
- An email is sent to the client upon form submission
- An interactive map showing the organisation's location

### Newsletter

- Signup form in the footer on every page
- When a new course or quiz is published, an email is automatically sent to all newsletter subscribers
- The admin can view the full list of subscribers from the WordPress dashboard

---

## Tech stack

| Layer | Technology |
|---|---|
| CMS | WordPress |
| Custom plugin | PHP, JavaScript |
| Custom theme | PHP, HTML, CSS |
| Content structure | Custom Post Types (CPT UI), Advanced Custom Fields (ACF) |
| SEO | Yoast SEO or SEO Press |
| Security | Security plugin, CAPTCHA, custom login URL, input validation |
| Performance | Cache plugin, image optimisation |
| Hosting | InfinityFree |

---

## Project structure

```
wp-content/
├── plugins/
│   └── learnsphere-quiz/
│       ├── learnsphere-quiz.php   # Plugin entry point and WordPress header
│       ├── bootstrap.php          # All plugin logic: Quiz CPT, ACF fields,
│       │                          # quiz shortcode, score system, newsletter triggers
│       ├── script.js              # Quiz front-end logic (question flow, score calc)
│       └── style.css              # Plugin styles
└── themes/
    └── learnsphere-theme/         # Custom theme (based on an existing responsive theme)
        ├── functions.php
        ├── header.php             # Global header with nav and social links
        ├── footer.php             # Global footer with newsletter form and copyright
        ├── front-page.php         # Home page template
        ├── page-courses.php       # Course list with search, filters, pagination
        ├── single-course.php      # Individual course page with comments
        ├── page-quiz.php          # Quiz list with search, filters, pagination
        ├── single-quiz.php        # Individual quiz page
        ├── page-contact.php       # Contact form and map
        └── style.css
```

---

## Installation (local)

### Prerequisites

- PHP local environment (MAMP, XAMPP, or equivalent)
- MySQL
- A web browser

### Steps

1. Download WordPress from https://wordpress.org/download/ and extract it into your local server's web root (e.g. `htdocs/learnsphere/`)

2. Create an empty MySQL database named `learnsphere` via phpMyAdmin

3. Open `http://localhost/learnsphere` in your browser and follow the WordPress installer. Enter your database name, username, password, and host

4. Once installed, access the admin at `http://localhost/learnsphere/wp-admin`

5. Copy the plugin folder into `wp-content/plugins/` and activate it under Plugins

6. Activate the custom theme under Appearance > Themes

7. Install and activate the following plugins:
   - Custom Post Type UI (CPT UI)
   - Advanced Custom Fields (ACF)
   - Yoast SEO or SEO Press
   - A cache plugin (e.g. WP Super Cache or W3 Total Cache)
   - A security plugin (e.g. Wordfence or iThemes Security)

8. Import the database export file included in the repository via phpMyAdmin to restore all content

9. Create the following pages and assign the corresponding shortcodes:

| Page | Shortcode |
|---|---|
| Quiz | `[learnsphere_quiz]` |
| Cours | `[learnsphere_liste_cours]` |

10. Set up the navigation menu (Accueil, Cours, Quiz, Contact) under Appearance > Menus

---

## Security

The project follows WordPress security best practices as required by the brief:
- Custom login URL (wp-admin and wp-login paths changed)
- CAPTCHA on forms
- Input validation on all user-submitted data
- Security analysis plugin installed
- No credentials or API keys committed to the repository

---

## Performance

- Cache plugin enabled to speed up page load times
- Automatic image optimisation on upload
- Resources minification where applicable

---

## Team

Responsibilities were split so each person owned a distinct technical layer.

| Role | Name | Responsibilities |
|---|---|---|
| Developer | Shanisya | Custom quiz plugin : Quiz CPT registration (via code), ACF fields, quiz shortcode and display logic, score system, newsletter email triggers, WordPress admin configuration (plugin activation, CPT UI setup, ACF, SEO, security, menus) |
| Developer | Candice | Custom theme : page templates, Course CPT, header, footer, homepage, course and quiz list pages, contact page, comment section |

Note: due to a computer issue during part of the project, Shanisya handled all WordPress admin interface tasks while Candice continued coding, ensuring neither person was blocked.

---

## Resources

- WordPress Developer Resources: https://developer.wordpress.org
- ACF Documentation: https://www.advancedcustomfields.com/resources/
- WordPress Plugin Developer Guide: https://developer.wordpress.org/plugins/
- WordPress Template Hierarchy: https://developer.wordpress.org/themes/classic-themes/basics/template-hierarchy/
- PHP Documentation: https://www.php.net/docs.php
