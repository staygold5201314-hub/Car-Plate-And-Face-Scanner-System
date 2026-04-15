# Car Plate Scanner & Face Scanner

A comprehensive web application for scanning vehicle number plates and recognizing faces to show owner details.

## Features

### Car Plate Scanner
- Camera-based OCR to scan license plates
- Manual plate number input
- Vehicle registration with owner details
- Database search and display
- Modern, responsive UI

### Face Scanner
- **Face Detection & Recognition**: Real-time face detection using face-api.js
- **Face Registration**: Register faces linked to vehicle plate numbers and owner information
- **Face Recognition**: Recognize registered faces and display associated vehicle details
- **Duplicate Prevention**: Automatic detection of duplicate face registrations
- **Face Database Management**: View, manage, and delete registered face data
- **Real-time Camera Feed**: Live video stream with face detection overlay
- **Face Image Storage**: Store face images as Base64 encoded data
- **Role-based Access**: Support for Student and Staff roles
- **Class Management**: Link faces to specific classes or departments
- **Contact Information**: Store phone numbers and additional details
- **Search & Filter**: Search through registered faces by various criteria

## Setup

1. Create MySQL database `car_plate_system`
2. Update `config.php` with your database credentials
3. Run the SQL script to create the `vehicles` table
4. Run `face_scanner.sql` to create the `face_data` table for Face Scanner
5. Configure OCR.Space API key in `config.php`
6. Deploy to web server with PHP support
7. Ensure HTTPS is enabled for camera access (required for face detection)

## Usage

### Car Plate Scanner
1. Open `index.php` in browser
2. Click "Start Camera" to activate camera
3. Position license plate in frame
4. Click "Capture & OCR" to scan
5. View owner details in popup

### Face Scanner
1. Navigate to `face_scanner.php` page
2. Click "Start Face Scan" to activate camera
3. Position face in the detection area
4. Click "Capture & Recognize" to identify registered faces
5. Click "Scan Face" for optimized face recognition
6. Register new faces by filling the form and clicking "Register Faces"
7. View registered faces in the "Register Faces" table
8. Click "Stop Camera" to deactivate camera

## API Endpoints

### Car Plate Scanner APIs
- `POST /api_register.php` - Register new vehicle
- `GET /api_search.php?plate=ABC1234` - Search by plate
- `POST /api_ocr.php` - OCR processing
- `GET /api_list.php` - List recent vehicles

### Face Scanner APIs
- `POST /api_face.php?action=register_face` - Register new face
- `POST /api_face.php?action=recognize_face` - Recognize face
- `GET /api_face.php?action=list_faces` - List registered faces
- `POST /api_face.php?action=delete_face` - Delete face record
- `POST /api_face.php?action=check_duplicate_face` - Check for duplicate faces
- `POST /api_face.php?action=check_exact_duplicate` - Check for exact duplicates

## Requirements

### System Requirements
- PHP 7.4+
- MySQL 5.7+
- Modern browser with camera support
- HTTPS enabled (required for camera access)

### API Keys
- OCR.Space API key (for plate recognition)

### External Libraries
- face-api.js (for face detection and recognition)
- Tesseract.js (for client-side OCR fallback)
- UI Framework (Bootstrap 5) (for UI components)
- Font Awesome (for icons)

### Browser Support
- Chrome 60+
- Firefox 55+
- Safari 11+
- Edge 79+
- Camera access permissions required