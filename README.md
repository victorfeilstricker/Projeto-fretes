# Freight Management System

A lightweight and intuitive web application developed to organize, register, and track freight operations. Designed with a clean interface across 3–4 core pages, the system helps streamline cargo control, delivery status monitoring, and basic logistics management.

## ✨ Key Features

* **Freight Registration:** Form to record new shipments with essential details such as origin, destination, client/driver information, cargo description, and freight value.
* **Shipment Tracking & Listing:** Overview table displaying all registered freights, allowing quick verification of delivery statuses (e.g., Pending, In Transit, Delivered).
* **Status Management & Updates:** Simple controls to update freight progress, edit entries, or remove completed/canceled records.
* **Clean & Responsive Layout:** Focused on usability and fast navigation between pages without unnecessary complexity.

## 🛠️ Tech Stack

* **Frontend:** HTML5, CSS3, JavaScript
* **Backend:** PHP *(remove or adjust if this project is frontend-only)*
* **Database:** MySQL / MariaDB *(remove or adjust if using LocalStorage or static data)*
* **Local Environment:** XAMPP (Apache + MySQL)

## 📂 Project Structure

```text
freight-management/
├── index.html / index.php      # Main dashboard / freight overview
├── cadastro.php                # New freight registration page
├── lista.php                   # Freight listing and status tracking
├── style.css                   # Application styling
└── conexao.php                 # Database connection (if applicable)
```

*(Adjust the filenames above to match your exact project files.)*

## 🚀 How to Run Locally

1. **Clone the repository:**
   ```bash
   git clone https://github.com/victorfeilstricker/YOUR_REPO_NAME.git
   ```
2. **Move to your local server (if using PHP/MySQL):**
   Place the project folder inside `C:\xampp\htdocs\` and start **Apache** and **MySQL** in the XAMPP Control Panel.
3. **Access in your browser:**
   * With XAMPP: `http://localhost/YOUR_FOLDER_NAME/`
   * Frontend-only: Simply open `index.html` directly in your browser.

## 📄 License

This project is open for portfolio and educational purposes. Developed by **Victor Feilstricker**.