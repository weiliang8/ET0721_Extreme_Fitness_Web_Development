Developed for **ET0721: Client-Server Application Development**, AY2021/2022 Semester 1, Singapore Polytechnic

# Extreme Fitness – Health and Fitness Website

**Extreme Fitness** is a full-stack website that encourages Singaporeans to lead a healthy lifestyle. It was built in 2021 during COVID-19, when lockdowns and tight restrictions made it harder to exercise outside the home.

The site brings free guided workouts, healthy recipes, a public blog and a fitness shop together in one place. Administrators can manage products, announcements, feedback and user accounts from the browser.

It is built with **HTML, CSS and JavaScript** on the front end, and **PHP** with a **MySQL** database on the back end.

## Technology Used

| Area | Technologies |
| --- | --- |
| Front end | HTML, CSS, JavaScript, Bootstrap, jQuery|
| Back end | PHP  |
| Database | MySQL|
| Integrations | PayPal JavaScript SDK, YouTube embeds, Google Maps embeds |


## Features

### For visitors

* **Workouts:** four guided HIIT plans, each with an embedded video, an exercise list and a stopwatch

  | Level | Duration |
  | --- | --- |
  | Beginner | 10 minutes |
  | Intermediate | 15 minutes |
  | Advanced | 20 minutes |
  | Expert | 30 minutes |

* **Recipes:** Soto Ayam Madura, Brown Chicken Rice, Mutton Curry and Pasta Alla Puttanesca, each with ingredients, steps, a video and a downloadable PDF
* **Shop:** product listing, session-based shopping cart and PayPal checkout
* **Blog:** share a photo and a caption on a public page
* **Feedback and ratings:** a validated feedback form and a five-star rating widget
* **Accounts:** registration and login

### For administrators

* **Products:** create, update and delete, including product images
* **Announcements:** create, update and delete the messages shown across the site
* **Feedback:** view and delete submissions
* **Users:** add and delete accounts, and assign the user or admin role


## Project Structure

```
├── FINAL SQL/FINAL SQL/
│   └── project.sql              Database tables and sample data
├── images/                      Demo GIFs used in this README
└── MiniProject/MiniProject/
    ├── index_home_page.php      Home page
    ├── index_mainworkouts.php   Workout plan listing
    ├── index_workout*.php       Beginner to expert workout pages
    ├── index_stopwatch.php      JavaScript stopwatch
    ├── index_ourmission.php     Our Mission page
    ├── add_rate.php             Star rating page
    ├── login.php, register.php  Account pages
    ├── server.php               Registration, login and user management logic
    ├── admin_ONLY_Page.php      Admin menu
    ├── user_management.php      User administration
    ├── blog_upload_image/       Public blog and uploaded images
    ├── feedback/                Feedback form and admin list
    ├── Portfolio/               Team profiles
    ├── recipes/                 Recipe pages and PDFs
    └── shopping/                Shop, cart, checkout, product and announcement admin
```

Shared files such as the navigation bar, footer and login pages are repeated in each section's folder.

## Database

| Table | Stores |
| --- | --- |
| `users` | Accounts and roles |
| `shop` | Products, prices and images |
| `announcement` | Site announcements |
| `feedback` | Feedback submissions |
| `images` | Blog photos and captions |
| `rate` | User ratings |



## Demo

### Visitor features

| Workout plans | Workout video and stopwatch |
| :---: | :---: |
| ![Browsing the four workout plans](images/workouts.gif) | ![Playing a workout video and using the stopwatch](images/workout-stopwatch.gif) |
| **Recipes** | **Recipe video and PDF** |
| ![Browsing recipes by cuisine](images/recipes.gif) | ![Watching a recipe video and opening its PDF](images/recipe-detail.gif) |
| **Shop and PayPal checkout** | **Public blog** |
| ![Adding products to the cart and paying with PayPal](images/shop-checkout.gif) | ![Uploading a photo and caption to the blog](images/blog.gif) |
| **Feedback form** | **Star rating** |
| ![Submitting the validated feedback form](images/feedback.gif) | ![Submitting a star rating](images/rating.gif) |

### Administrator features

| Manage products | Manage announcements |
| :---: | :---: |
| ![Adding and deleting products](images/admin-products.gif) | ![Adding and editing announcements](images/admin-announcements.gif) |
| **Manage feedback** | |
| ![Deleting a feedback entry](images/admin-feedback.gif) | |

### Video walkthroughs

* [Demo overview](https://www.youtube.com/watch?v=nza4NpSdwqs)
* [User's point of view](https://www.youtube.com/watch?v=bZZLfacj6R8)
* [Admin's point of view](https://www.youtube.com/watch?v=8Nq--Y6t4Y4)
* [Home page](https://www.youtube.com/watch?v=eEGWETHPnzE)
* [Sign in and register](https://www.youtube.com/watch?v=EF03KfM2u6k)
* [Add and delete users](https://www.youtube.com/watch?v=DTfF2mqyMow)

## Getting Started

### Requirements

* A local Apache, PHP and MySQL stack, such as WampServer or XAMPP. The database was exported from PHP 7.3 and MySQL 5.7.
* An internet connection, because Bootstrap, jQuery, PayPal and the videos load from the web

### Installation

1. Clone or download this repository
2. Copy the **inner** `MiniProject/MiniProject` folder into your web root (`www` for WampServer, `htdocs` for XAMPP). Keep the name `MiniProject`, because the page links depend on it
3. In phpMyAdmin, create a database named `project`
4. Import `FINAL SQL/FINAL SQL/project.sql` into that database
5. Start Apache and MySQL, then open:

   ```
   http://localhost:8080/MiniProject/index_home_page.php
   ```

   If Apache runs on another port, change `8080` to match. Also update the payment redirect in `shopping/shop_cart.php`, which uses port 8080

### Configuration

* **Database:** search the PHP files for `<REPLACE_USERNAME>` and `<REPLACE_PASSWORD>`, and replace every one with your MySQL username and password. A default WampServer or XAMPP install uses `root` with an empty password. The site will not connect until you do
* **PayPal:** in `shopping/shop_cart.php`, replace `<REPLACE_PAYPAL_CLIENT_ID>` with your own PayPal **sandbox** client ID. Checkout will not work until you do
* **Admin pages:** choose **Admin Control** in the footer to log in. The imported `users` table includes sample accounts, and those with `user_type` set to `admin` are administrators

## Contribution

Built in a team of 4. I worked on the shop and the feedback system:

* **Shop:** built the user interface and the PHP and MySQL as backend, which including the announment, product listing and shopping cart as well as admin page to add, update and delete announment and products informations
* **Payment:** integrated PayPal checkout using the PayPal JavaScript SDK, tested in sandbox mode
* **Feedback:** built a validated feedback form that saves to the database, and an admin page to view and delete submissions
