# PHP Health Management System (Doctor & Nurse)

## Overview

The PHP Health Management System is a simple, secure, and role-based web application designed to assist healthcare facilities in recording and managing patient health information. The system is built using **PHP**, **HTML**, **CSS**, and **MySQL**, with a focus on data integrity, security, and medical best practices.

## Features

### User Roles

The system supports two main user roles:

- **Nurses**: Responsible for registering patients and recording vital health information during each visit, such as weight, blood pressure, and patient status.
- **Doctors**: Can access patient records, review visit history, and add medical notes or diagnoses.

### Key Design Principles

#### Append-Only Visit Data

A key design principle of the system is that patient visit data is **append-only**. Each patient visit is recorded as a new entry rather than overwriting existing data. This ensures that:

- The complete medical history of a patient is preserved
- Accountability and traceability are maintained
- Data accuracy is guaranteed
- The approach aligns with real-world healthcare information systems

#### Security & Authentication

The application includes a secure authentication system with the following features:

- Staff members log in using **encrypted (hashed) passwords**
- Passwords are never stored in plain text
- Ensures confidentiality and protection against unauthorized access
- Access to system features is restricted based on user roles
- Prevents nurses and doctors from performing actions outside their responsibilities

## Technology Stack

- **Backend**: PHP
- **Frontend**: HTML, CSS, JavaScript
- **Database**: MySQL
- **Architecture**: Role-based Access Control (RBAC)

## Use Cases

This project serves as:

- A functional healthcare record management prototype
- Suitable for small clinics
- Ideal for academic demonstrations
- A foundation for more advanced hospital management systems

## Installation & Setup

_Instructions for installation and setup will be added soon._

## Contributing

_Guidelines for contributing will be added soon._

## License

_License information will be added soon._

---

**Last Updated**: February 2026
