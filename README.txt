================================================================================
                        PASTIMES - PROJECT README
                  Second-Hand Branded Clothing Web Application
================================================================================
Module:     Application Development
Group:      Gosego Katlego Matlokwe (ST10437390)
            Onneile Malebogo Shuping (ST10437390)
Year:       2026
================================================================================


IMPORTANT - READ THIS FIRST
============================
Before you open any page of the website, you MUST run the setup file first.
The setup file creates all the database tables and loads the sample data that
the website depends on.

  STEP 1: Make sure WAMP (or XAMPP) is running and MySQL is active.

  STEP 2: Open your browser and go to:

          http://localhost/pastimes/setup.php

  STEP 3: Wait for the page to display:
          "Setup complete! Go to Shop"

  STEP 4: You can now use the website normally.

  WARNING: Running setup.php will DROP and RECREATE all tables. Do not run
  it again after you have started using the site, as it will erase all data.


--------------------------------------------------------------------------------
PROJECT OVERVIEW
--------------------------------------------------------------------------------
Pastimes is a web-based second-hand branded clothing marketplace. It allows
customers to browse and purchase pre-loved clothing items, sellers to list
their items for admin approval, and an administrator to manage the entire
platform including users, products, orders, and communications.

The application is built using:
  - PHP (server-side logic)
  - MySQL (database via WAMP)
  - HTML & CSS (front-end and styling)
  - MySQLi (database connection)


--------------------------------------------------------------------------------
DATABASE SETUP
--------------------------------------------------------------------------------
Database Name:  ClothingStore
Connection:     localhost | root | (no password)

The setup.php script will automatically create the following tables:
  - tblUser         : Customer and seller accounts
  - tblAdmin        : Administrator login accounts
  - tblProduct      : Clothing listings
  - tblCartItem     : Shopping cart items
  - tblOrder        : Customer orders
  - tblOrderItem    : Individual items within each order
  - tblAddress      : Customer delivery addresses
  - tblMessage      : Messages between users and admin

If you need to change the database credentials, edit DBConn.php in the
project root folder.


--------------------------------------------------------------------------------
DEFAULT LOGIN CREDENTIALS
--------------------------------------------------------------------------------
After running setup.php, the following accounts are available:

  ADMIN LOGIN
  -----------
  URL:       http://localhost/pastimes/admin/login.php
  Username:  admin
  Password:  admin123

  CUSTOMER / SELLER LOGINS
  ------------------------
  Login URL: http://localhost/pastimes/user/login.php
  Accounts are loaded from userData.txt during setup.
  Refer to userData.txt for available email and password combinations.


--------------------------------------------------------------------------------
PROJECT FOLDER STRUCTURE
--------------------------------------------------------------------------------
pastimes/
  admin/          - Admin panel pages (dashboard, users, listings, messages)
  cart/           - Shopping cart, checkout, and order confirmation
  messages/       - User-to-user messaging system
  seller/         - Seller dashboard and product listing form
  shop/           - Product browsing, category, and product detail pages
  support/        - About, Contact, and FAQ pages
  user/           - Login, register, dashboard, profile, orders, addresses
  DBConn.php      - Database connection configuration
  index.php       - Homepage
  setup.php       - Database setup and sample data loader
  style.css       - Global stylesheet used across all pages
  userData.txt    - Sample user data loaded by setup.php
  imageLinks.txt  - Product image URLs loaded by setup.php


--------------------------------------------------------------------------------
PART 1 & 2 - CORE FEATURES (Prototype and Development)
--------------------------------------------------------------------------------
The following features were implemented as part of the initial prototype
and developed further in the second submission:

  CUSTOMER FEATURES
  - Register and log in to a personal account
  - Browse all products with filters (category, condition, price range)
  - Search for products by brand or description
  - View individual product detail pages with images
  - Add items to the shopping cart
  - Edit cart items (update quantity or remove items)
  - Proceed to checkout with delivery address and payment method selection
  - Continue shopping from the cart or order confirmation page
  - View order history in the user dashboard
  - Send messages to sellers about specific products

  SELLER FEATURES
  - Register as a seller and await admin verification
  - Submit clothing items for approval with brand, description, image URL,
    size, condition, category, and price
  - View all personal listings and their approval status
  - Receive and reply to messages from buyers

  ADMIN FEATURES
  - Secure admin login (separate from user login)
  - View dashboard with site statistics
  - Verify or reject pending seller accounts
  - Approve or reject pending product listings
  - Manage all orders and view order details
  - View sales reports


--------------------------------------------------------------------------------
PART 3 - NEW FEATURES (Final Submission)
--------------------------------------------------------------------------------
The following features were added for the final submission to meet all
outstanding requirements:

  1. PRODUCT IMAGE SUPPORT
     ----------------------
     Sellers can now include an image URL when submitting a listing.
     Images are displayed on:
       - The homepage Featured Items section
       - The shop product grid (products.php)
       - The product detail page (product.php)
       - The admin listings management table
     If no image URL is provided, a fallback placeholder is shown.
     Both full URLs (https://...) and local filenames are supported.
     Files affected: index.php, seller/sell.php, shop/product.php,
                     admin/listings.php

  2. ADMIN: ADD, EDIT & DELETE CLOTHING ITEMS
     ------------------------------------------
     The admin can now fully manage all product listings, not just approve
     or reject pending ones. New capabilities include:
       - ADD a new product directly from the admin panel using a form that
         includes seller, category, brand, size, condition, price, image
         URL, description, and status fields.
       - EDIT any existing product with a pre-filled inline form.
       - DELETE any product permanently with a confirmation prompt.
       - All products (approved, pending, sold, rejected) are now visible
         in the admin listings table with colour-coded status badges.
     File affected: admin/listings.php

  3. ADMIN: ADD, EDIT & DELETE USER ACCOUNTS
     -----------------------------------------
     The admin can now fully manage all user accounts. New capabilities include:
       - ADD a new user account with full name, email, username, password
         (securely hashed), role, and status.
       - EDIT any existing user's name, email, username, role, and status
         using a pre-filled inline form.
       - DELETE a user account with a confirmation prompt.
       - MESSAGE any user directly from the users table via a Message button.
       - Status badges are colour-coded: green = verified, orange = pending,
         red = suspended.
     File affected: admin/users.php

  4. ADMIN MESSAGING SYSTEM
     -----------------------
     A dedicated messaging page was created for the administrator, allowing
     the admin to communicate with both sellers and buyers to ensure correct
     item delivery and condition verification. Features include:
       - Compose and send a new message to any registered user from a
         quick-send form at the top of the page.
       - View a sidebar list of all ongoing conversations.
       - Open any conversation to read the full chat history.
       - Reply to messages directly from within the conversation view.
       - Unread message counts are shown on each conversation entry.
       - Messages sent by admin appear in the recipient's inbox just like
         messages from any other user.
       - The Messages link is accessible from the navigation bar on all
         admin pages.
     File created: admin/messages.php
     Files updated: admin/index.php, admin/orders.php, admin/verify.php,
                    admin/listings.php, admin/users.php

     IMPORTANT NOTE FOR ADMIN MESSAGING:
     Admin messaging requires a tblUser record for admin@pastimes.com.
     If messages are not working, run this SQL in phpMyAdmin:

       INSERT INTO tblUser (full_name, email, username, password_hash, user_role, user_status)
       VALUES ('Admin', 'admin@pastimes.com', 'admin', 'N/A', 'customer', 'verified');


--------------------------------------------------------------------------------
HOW TO RUN THE PROJECT
--------------------------------------------------------------------------------
  1. Install WAMP Server (https://www.wampserver.com) if not already installed.
  2. Place the entire 'pastimes' folder inside: C:\wamp64\www\
  3. Start WAMP and ensure Apache and MySQL are both green/running.
  4. Open your browser and navigate to:
         http://localhost/pastimes/setup.php
  5. Confirm the setup completes successfully.
  6. Navigate to the homepage:
         http://localhost/pastimes/index.php
  7. To access the admin panel:
         http://localhost/pastimes/admin/login.php
         Username: admin | Password: admin123


--------------------------------------------------------------------------------
KNOWN REQUIREMENTS
--------------------------------------------------------------------------------
  - PHP 7.4 or higher
  - MySQL 5.7 or higher
  - WAMP Server (or XAMPP as an alternative)
  - A modern web browser (Chrome, Firefox, Edge)
  - Internet connection (for loading product images from external URLs)


================================================================================
END OF README
================================================================================
