# SkillPro Educational Platform

## Overview

SkillPro Institute is a professional training and educational platform for managing courses, student enrollments, and instructor management. The project is built as a React/TypeScript frontend application using Vite as the build tool, with plans for a PHP/MySQL backend integration.

The platform aims to provide course management, student enrollment tracking, and administrative functionality for educational institutions.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Frontend Architecture
- **Framework**: React with TypeScript
- **Build Tool**: Vite (using bolt-vite-react-ts template)
- **Entry Point**: `src/main.tsx` renders into the root div in `index.html`
- **Styling**: Custom CSS with CSS variables for theming, located in `public/css/style.css`
- **Design System**: Black and white minimalist design with Inter font family
- **JavaScript Utilities**: Form validation and Bootstrap tooltip initialization in `public/js/main.js`

### Planned Backend Architecture
- **Server**: PHP 7.4+ with Apache or Nginx
- **Database**: MySQL 8.0+ with InnoDB storage engine
- **Required PHP Extensions**: MySQLi, PDO, OpenSSL, cURL

### Design Patterns
- Component-based UI architecture (React)
- CSS custom properties for consistent theming
- Progressive enhancement with JavaScript form validation

## External Dependencies

### Frontend Dependencies
- React and React DOM
- TypeScript
- Vite build system
- Bootstrap (for tooltips and UI components, referenced in main.js)

### Planned Backend Dependencies
- MySQL database server
- PHP MySQLi extension for database connectivity
- PHP PDO for prepared statements (optional)
- PHP OpenSSL for secure connections
- PHP cURL for external API calls

### Third-Party Services
- None currently integrated; the architecture supports external API calls via PHP cURL