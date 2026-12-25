# 🪵 ATAKET WOOD - Premium E-Commerce Store

A professional, full-stack e-commerce web application developed to showcase proficiency in **PHP, MySQL, and Modern UI/UX Design**. This platform provides a tailored digital solution for a boutique woodwork business, balancing technical performance with a luxurious brand identity.

---

## 🎨 Visual Identity (The 70/20/10 Rule)
This project is built with a strategic branding approach to ensure a premium user experience:
* **70% Base (Light Beige - `#F9F7F2`):** Used for backgrounds and layout to create a clean, airy, and modern environment.
* **20% Secondary (Deep Wood - `#5D4037`):** Applied to primary branding elements, headers, and core navigation.
* **10% Accent (Gold - `#C6A664`):** Strategically used for "Call to Action" buttons and key highlights to draw user attention.

---

## 🚀 Key Features

* **User Accounts:** Registration, login and a profile page to change the name, e-mail and password.
    * Passwords are saved as bcrypt hashes (`password_hash`). An older account with an md5 password is upgraded at its next login.
    * Login lives in the PHP session. The browser never holds the number of the user.
* **Protected Requests:** Every query uses prepared statements, every form carries a secret token, and texts are escaped before they are shown.
* **Dynamic Product Catalog:** Products are fetched dynamically from a MySQL database with real-time price and image rendering.
* **Integrated Shopping Cart:**
    * Real-time cart counter badge in the header.
    * Update quantities and remove items directly from the cart.
    * Prices are read from the database, never from the form.
* **Checkout and Orders:**
    * Checkout flow that saves the order, and a page where customers follow their orders.
    * Simulated payment methods (Cash on Delivery & Bank Transfer).
* **Responsive UI:** Fully optimized with custom CSS and Bootstrap 4.5 for a seamless experience on Mobile, Tablet, and Desktop.

---

## 🛠️ Tech Stack

* **Back-end:** PHP 8.x (Procedural)
* **Database:** MySQL (MariaDB)
* **Front-end:** HTML5, CSS3 (Custom Flexbox & Brand Styling), Bootstrap 4.5
* **Interactivity:** JavaScript (jQuery & Popper.js) for smooth UI components and dropdowns.
* **Tools:** XAMPP, phpMyAdmin, VS Code.

---

## 📸 Project Showcase

<table>
  <tr>
    <th>Desktop View (Full Site)</th>
    <th>Mobile View (Responsive)</th>
  </tr>
  <tr>
    <td><img src="screenshots/Desktop_View.webp" alt="The store on a desktop screen: five wooden panels with prices" width="496"></td>
    <td><img src="screenshots/Mobile_View.webp" alt="The store on a phone screen" width="304"></td>
  </tr>
</table>

---

## ⚙️ Installation & Setup

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/Mainalashram/E-CommerceSystem.git
    ```
2.  **Database Configuration:**
    * Import the `ataket_shop.sql` file into your local phpMyAdmin. It creates the `ataket_shop` database with sample data.
    * Ensure the `config.php` matches your local server settings (Port, Username, Password).
3.  **Run the project:**
    * Place the project folder in `C:/xampp/htdocs/`.
    * Access via `http://localhost/E-CommerceSystem/index.php`.
4.  **Sign in with the sample account:** `main.alashram@gmail.com`, password `demo1234`. It exists only in this sample database.

---

## 📜 License
This project is open-source and available under the MIT License.

---
**Developed by Main alashram** - 2022
*Refined and optimized for premium woodcraft retail.*