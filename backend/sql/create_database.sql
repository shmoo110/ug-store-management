-- Create database
CREATE DATABASE IF NOT EXISTS ug_store_management;
USE ug_store_management;

-- Users table
CREATE TABLE users (
    id VARCHAR(50) PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'headmaster', 'deputy', 'unit_staff') NOT NULL,
    unit VARCHAR(50),
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Items table
CREATE TABLE items (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    current_stock INT DEFAULT 0,
    unit_price DECIMAL(10,2) DEFAULT 0.00,
    unit_of_measure VARCHAR(20) DEFAULT 'pieces',
    reorder_level INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Suppliers table
CREATE TABLE suppliers (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    tin_number VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Item requests table
CREATE TABLE item_requests (
    id VARCHAR(50) PRIMARY KEY,
    request_number VARCHAR(20) UNIQUE NOT NULL,
    requester_id VARCHAR(50) NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    quantity_requested INT NOT NULL,
    quantity_approved INT DEFAULT 0,
    purpose TEXT,
    status ENUM('pending', 'approved', 'rejected', 'partially_approved') DEFAULT 'pending',
    approver_id VARCHAR(50),
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (requester_id) REFERENCES users(id),
    FOREIGN KEY (approver_id) REFERENCES users(id)
);

-- Purchase requests table
CREATE TABLE purchase_requests (
    id VARCHAR(50) PRIMARY KEY,
    request_number VARCHAR(20) UNIQUE NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    estimated_cost DECIMAL(10,2),
    justification TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    requested_by VARCHAR(50) NOT NULL,
    approved_by VARCHAR(50),
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (requested_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
);

-- Purchase orders table
CREATE TABLE purchase_orders (
    id VARCHAR(50) PRIMARY KEY,
    po_number VARCHAR(20) UNIQUE NOT NULL,
    supplier_id VARCHAR(50),
    item_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    unit_cost DECIMAL(10,2),
    total_cost DECIMAL(10,2),
    status ENUM('pending', 'ordered', 'received') DEFAULT 'pending',
    purchase_request_id VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
    FOREIGN KEY (purchase_request_id) REFERENCES purchase_requests(id)
);

-- GRN table
CREATE TABLE grn (
    id VARCHAR(50) PRIMARY KEY,
    grn_number VARCHAR(20) UNIQUE NOT NULL,
    po_number VARCHAR(20) NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    quantity_ordered INT NOT NULL,
    quantity_received INT NOT NULL,
    invoice_number VARCHAR(50),
    tin_number VARCHAR(50),
    condition_notes TEXT,
    received_by VARCHAR(50) NOT NULL,
    received_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (received_by) REFERENCES users(id)
);

-- Item issuances table
CREATE TABLE item_issuances (
    id VARCHAR(50) PRIMARY KEY,
    request_id VARCHAR(50) NOT NULL,
    collector_name VARCHAR(100),
    issued_quantity INT NOT NULL,
    rejected_quantity INT DEFAULT 0,
    rejection_reason TEXT,
    issued_by VARCHAR(50) NOT NULL,
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES item_requests(id),
    FOREIGN KEY (issued_by) REFERENCES users(id)
);

-- Stock movements table
CREATE TABLE stock_movements (
    id VARCHAR(50) PRIMARY KEY,
    item_id VARCHAR(50) NOT NULL,
    movement_type ENUM('in', 'out') NOT NULL,
    quantity INT NOT NULL,
    reference_type VARCHAR(50),
    reference_id VARCHAR(50),
    notes TEXT,
    created_by VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Notifications table
CREATE TABLE notifications (
    id VARCHAR(50) PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(50) NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert default admin user
INSERT INTO users (id, email, full_name, role, password_hash) VALUES 
('admin-1', 'admin@ug.edu.gh', 'Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');