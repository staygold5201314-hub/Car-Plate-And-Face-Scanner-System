<?php
// Simple UI to scan or enter vehicle plate and show owner details
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Car Plate Scanner</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" id="ui-framework-css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
	<style>
:root {
	--bg-primary: #ffffff;
	--bg-secondary: #ffffff;
	--bg-card: #ffffff;
	--text-primary: #2563eb;
	--text-secondary: #1f2937;
	--text-muted: #6b7280;
	--accent-blue: #0f3460;
	--accent-green: #00d4aa;
	--accent-orange: #ff6b35;
	--accent-purple: #8b5cf6;
	--accent-red: #ef4444;
	--accent-pink: #ec4899;
	--accent-cyan: #06b6d4;
	--accent-indigo: #6366f1;
	--accent-emerald: #10b981;
	--accent-yellow: #f59e0b;
	--accent-lime: #84cc16;
	--accent-teal: #14b8a6;
	--accent-violet: #8b5cf6;
	--accent-rose: #f43f5e;
	--accent-sky: #0ea5e9;
	--accent-mint: #6ee7b7;
	--accent-coral: #ff7f7f;
	--accent-lavender: #a78bfa;
	--accent-gold: #fbbf24;
	--accent-silver: #9ca3af;
	--accent-copper: #d97706;
	--accent-ruby: #dc2626;
	--accent-sapphire: #2563eb;
	--accent-emerald-dark: #059669;
	--accent-amethyst: #7c3aed;
	--accent-turquoise: #20d4c7;
	--accent-magenta: #e91e63;
	--accent-lime-green: #8bc34a;
	--accent-deep-purple: #673ab7;
	--accent-light-blue: #03a9f4;
	--accent-amber: #ffc107;
	--accent-deep-orange: #ff5722;
	--accent-brown: #795548;
	--accent-blue-grey: #607d8b;
}

body {
	background: #ffffff;
	color: var(--text-secondary);
	font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
	font-weight: 500;
	font-size: 16px;
	line-height: 1.6;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	-moz-osx-font-smoothing: grayscale;
	min-height: 100vh;
	position: relative;
	overflow-x: hidden;
}

body::before {
	display: none;
}


.header {
	background: #ffffff;
	border-bottom: 2px solid #e5e7eb;
	padding: 3rem 0;
	margin-bottom: 3rem;
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	position: relative;
}


.header h1 {
	color: var(--text-primary);
	font-weight: 900;
	font-size: 3rem;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	text-shadow: none;
	letter-spacing: -0.03em;
	margin-bottom: 0.75rem;
	position: relative;
	z-index: 1;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.header p {
	color: var(--text-muted);
	font-size: 1.3rem;
	font-weight: 600;
	line-height: 1.6;
	margin: 0;
	position: relative;
	z-index: 1;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.card {
	background: #ffffff;
	border: 2px solid #e5e7eb;
	border-radius: 20px;
	padding: 2rem;
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	transition: all 0.2s ease;
	position: relative;
}

.card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 3px;
	background: linear-gradient(90deg, var(--accent-emerald), var(--accent-cyan), var(--accent-gold));
}

.card:hover {
	transform: translateY(-2px);
	box-shadow: 0 12px 30px rgba(0,0,0,0.4);
	border-color: rgba(255, 107, 157, 0.5);
}

.card h2 {
	color: var(--text-primary);
	font-weight: 800;
	font-size: 1.7rem;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	margin-bottom: 2rem;
	border-bottom: 4px solid var(--accent-sapphire);
	padding-bottom: 1rem;
	position: relative;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	letter-spacing: -0.02em;
}

.card h2::after {
	content: '';
	position: absolute;
	bottom: -4px;
	left: 0;
	width: 60px;
	height: 3px;
	background: linear-gradient(90deg, var(--accent-emerald), var(--accent-gold));
	border-radius: 2px;
}

.scanner {
	position: relative;
	width: 100%;
	aspect-ratio: 4/3;
	background: #000;
	border-radius: 15px;
	overflow: hidden;
	border: 3px solid var(--accent-sapphire);
	box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
	transition: all 0.2s ease;
}

.scanner:hover {
	border-color: var(--accent-emerald);
	box-shadow: 0 12px 25px rgba(0, 212, 170, 0.4);
}

video {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.roi {
	position: absolute;
	inset: 0;
	pointer-events: none;
}

.roi::after {
	content: '';
	position: absolute;
	left: 15%;
	right: 15%;
	top: 35%;
	bottom: 35%;
	border: 3px dashed var(--accent-emerald);
	box-shadow: 0 0 0 9999px rgba(0,0,0,0.4) inset;
	border-radius: 15px;
	animation: pulse 2s infinite;
}

@keyframes pulse {
	0%, 100% { 
		opacity: 1; 
	}
	50% { 
		opacity: 0.7; 
	}
}

.btn-camera {
	background: linear-gradient(45deg, var(--accent-sapphire), var(--accent-emerald-dark));
	border: none;
	color: white;
	padding: 1rem 2rem;
	border-radius: 25px;
	font-weight: 700;
	font-size: 1rem;
	transition: all 0.2s ease;
	box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
}

.btn-camera:hover {
	transform: translateY(-2px);
	box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
	color: white;
}

.btn-stop {
	background: linear-gradient(45deg, var(--accent-ruby), var(--accent-orange));
	border: none;
	color: white;
	padding: 1rem 2rem;
	border-radius: 25px;
	font-weight: 700;
	font-size: 1rem;
	transition: all 0.2s ease;
	box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
}

.btn-stop:hover {
	transform: translateY(-2px);
	box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
	color: white;
}

.btn-capture {
	background: linear-gradient(45deg, var(--accent-emerald), var(--accent-mint));
	border: none;
	color: white;
	padding: 1rem 2rem;
	border-radius: 25px;
	font-weight: 700;
	font-size: 1rem;
	transition: all 0.2s ease;
	box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.btn-capture:hover {
	transform: translateY(-2px);
	box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
	color: white;
}

.btn-search {
	background: linear-gradient(45deg, var(--accent-gold), var(--accent-copper));
	border: none;
	color: white;
	padding: 1rem 2rem;
	border-radius: 25px;
	font-weight: 700;
	font-size: 1rem;
	transition: all 0.2s ease;
	box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
}

.btn-search:hover {
	transform: translateY(-2px);
	box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
	color: white;
}

.btn-register {
	background: linear-gradient(45deg, var(--accent-amethyst), var(--accent-purple));
	border: none;
	color: white;
	padding: 1rem 2rem;
	border-radius: 25px;
	font-weight: 700;
	font-size: 1rem;
	transition: all 0.2s ease;
	box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
}

.btn-register:hover {
	transform: translateY(-2px);
	box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4);
	color: white;
}

.btn-edit {
	background: linear-gradient(45deg, var(--accent-gold), var(--accent-copper));
	border: none;
	color: white;
	padding: 0.6rem 1.2rem;
	border-radius: 20px;
	font-weight: 600;
	font-size: 0.9rem;
	transition: all 0.2s ease;
	box-shadow: 0 3px 10px rgba(251, 191, 36, 0.3);
	margin-right: 1rem;
	min-width: 80px;
	display: inline-block;
}

.btn-edit:hover {
	transform: translateY(-1px);
	box-shadow: 0 5px 15px rgba(251, 191, 36, 0.4);
	color: white;
}

.btn-delete {
	background: linear-gradient(45deg, var(--accent-ruby), var(--accent-red));
	border: none;
	color: white;
	padding: 0.6rem 1.2rem;
	border-radius: 20px;
	font-weight: 600;
	font-size: 0.9rem;
	transition: all 0.2s ease;
	box-shadow: 0 3px 10px rgba(220, 38, 38, 0.3);
	min-width: 80px;
	display: inline-block;
}

.btn-delete:hover {
	transform: translateY(-1px);
	box-shadow: 0 5px 15px rgba(220, 38, 38, 0.4);
	color: white;
}

/* Action buttons container */
.action-buttons {
	display: flex;
	gap: 1rem;
	align-items: center;
	justify-content: center;
	flex-wrap: wrap;
}

.action-buttons .btn-edit,
.action-buttons .btn-delete {
	margin-right: 0;
	margin-left: 0;
	flex-shrink: 0;
}

button {
	font-family: 'Inter', 'Segoe UI', sans-serif;
	font-weight: 700;
	font-size: 1.1rem;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	letter-spacing: 0.02em;
}

button:disabled {
	opacity: 0.6;
	cursor: not-allowed;
	transform: none !important;
}

button:disabled::before {
	display: none;
}

.hint {
	color: var(--text-muted);
	font-size: 1.1rem;
	font-weight: 600;
	line-height: 1.6;
	margin-top: 2rem;
	font-style: italic;
	padding: 1.5rem;
	background: #f9fafb;
	border-radius: 20px;
	border-left: 5px solid var(--accent-sapphire);
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.form-control {
	background: #ffffff;
	border: 2px solid #d1d5db;
	color: var(--text-secondary);
	border-radius: 15px;
	padding: 1rem 1.5rem;
	transition: all 0.2s ease;
	font-size: 1rem;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	font-weight: 600;
}

.form-control:focus {
	background: #ffffff;
	border-color: var(--accent-sapphire);
	color: var(--text-secondary);
	box-shadow: 0 0 0 0.3rem rgba(37, 99, 235, 0.1);
	transform: translateY(-1px);
	outline: none;
}

.form-control::placeholder {
	color: var(--text-muted);
	font-weight: 700;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	opacity: 1;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.form-select {
	background: #ffffff;
	border: 2px solid #d1d5db;
	color: var(--text-secondary);
	border-radius: 15px;
	padding: 1rem 1.5rem;
	transition: all 0.2s ease;
	font-size: 1rem;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	font-weight: 600;
	appearance: none;
	background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%231f2937' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
	background-position: right 1rem center;
	background-repeat: no-repeat;
	background-size: 1.5em 1.5em;
	padding-right: 3rem;
}

.form-select option {
	background: var(--bg-card);
	color: var(--text-secondary);
	font-weight: 700;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	padding: 1rem;
	font-size: 1.1rem;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.form-select:focus {
	background: #ffffff;
	border-color: var(--accent-sapphire);
	color: var(--text-secondary);
	box-shadow: 0 0 0 0.3rem rgba(37, 99, 235, 0.1);
	transform: translateY(-1px);
	outline: none;
}

.ocr-output {
	margin-top: 2rem;
	font-size: 1.1rem;
	font-weight: 600;
	color: var(--text-muted);
	min-height: 40px;
	padding: 1.5rem;
	background: #f9fafb;
	border-radius: 20px;
	border-left: 6px solid var(--accent-sapphire);
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	font-family: 'Inter', 'Segoe UI', sans-serif;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	line-height: 1.6;
}

.msg {
	margin-top: 2rem;
	font-size: 1.1rem;
	font-weight: 600;
	padding: 1.5rem;
	border-radius: 20px;
	box-shadow: 0 8px 20px rgba(0,0,0,0.3);
	font-family: 'Inter', 'Segoe UI', sans-serif;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	line-height: 1.6;
}

.table {
	color: var(--text-secondary);
	border-radius: 20px;
	overflow: hidden;
	box-shadow: 0 15px 40px rgba(0,0,0,0.4);
	font-family: 'Inter', 'Segoe UI', sans-serif;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.table th {
	background: #f3f4f6;
	border-bottom: 5px solid var(--accent-sapphire);
	color: var(--text-primary);
	font-weight: 800;
	font-size: 1.15rem;
	padding: 1.8rem;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.table td {
	border-bottom: 3px solid #e5e7eb;
	padding: 1.5rem 1.8rem;
	font-weight: 600;
	font-size: 1.05rem;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	line-height: 1.6;
	background: #ffffff;
}

.table tbody tr:hover {
	background: #f9fafb;
}

.modal { 
	position: fixed; 
	inset: 0; 
	display: flex; 
	align-items: center; 
	justify-content: center; 
	background: rgba(0,0,0,0.8); 
	z-index: 1000;
	opacity: 1;
	visibility: visible;
	transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
	backdrop-filter: blur(12px);
	padding: 2rem;
	overflow-y: auto;
}
.modal.hidden { 
	display: none !important;
	opacity: 0;
	visibility: hidden;
}
.modal-content {
	background: #ffffff;
	border: 2px solid #e5e7eb;
	border-radius: 20px;
	padding: 2rem;
	max-width: 600px;
	width: 90%;
	max-height: 90vh;
	overflow-y: auto;
	box-shadow: 0 10px 30px rgba(0,0,0,0.2);
	transform: scale(1);
	transition: transform 0.2s ease;
	margin: auto;
}

.modal-content:hover {
	transform: scale(1.01);
}

.modal-header {
	border-bottom: 2px solid #e5e7eb;
	margin-bottom: 1.5rem;
	padding-bottom: 1rem;
	position: relative;
}

.modal-header::after {
	content: '';
	position: absolute;
	bottom: -2px;
	left: 0;
	width: 50px;
	height: 2px;
	background: linear-gradient(90deg, var(--accent-emerald), var(--accent-cyan));
	border-radius: 1px;
}

.modal-title {
	color: var(--text-primary);
	font-weight: 800;
	font-size: 1.8rem;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	margin: 0;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	letter-spacing: -0.02em;
}

.close {
	color: var(--text-muted);
	font-size: 2.5rem;
	opacity: 0.8;
	cursor: pointer;
	float: right;
	transition: all 0.4s ease;
	padding: 0.75rem;
	border-radius: 50%;
	width: 50px;
	height: 50px;
	display: flex;
	align-items: center;
	justify-content: center;
}

.close:hover {
	color: var(--accent-ruby);
	opacity: 1;
	background: rgba(233, 69, 96, 0.15);
	transform: rotate(90deg);
}

.result .kv {
	display: grid;
	grid-template-columns: 200px 1fr;
	gap: 2rem;
	margin-bottom: 1.5rem;
	padding: 1.5rem;
	background: #f9fafb;
	border-radius: 20px;
	border: 2px solid #e5e7eb;
	transition: all 0.4s ease;
	position: relative;
	overflow: hidden;
}

.result .kv::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	width: 5px;
	height: 100%;
	background: linear-gradient(180deg, var(--accent-emerald), var(--accent-cyan));
}

.result .kv:hover {
	transform: translateX(4px);
	box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.result .kv span {
	color: var(--text-muted);
	font-weight: 700;
	font-size: 1.1rem;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	display: flex;
	align-items: center;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.result .kv div {
	color: var(--text-secondary);
	font-weight: 600;
	font-size: 1.1rem;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	line-height: 1.5;
}

.btn-icon {
	margin-right: 1rem;
	font-size: 1.2rem;
}

.actions {
	margin-top: 2rem;
	display: flex;
	gap: 1.5rem;
	flex-wrap: wrap;
}

.manual-input {
	display: flex;
	gap: 1.5rem;
	align-items: end;
}

.grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 2rem;
}

.grid label {
	color: var(--text-muted);
	font-size: 1.1rem;
	font-weight: 700;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	display: flex;
	flex-direction: column;
	gap: 0.75rem;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
	line-height: 1.5;
}

.badge {
	padding: 0.75rem 1.25rem;
	border-radius: 25px;
	font-weight: 700;
	font-size: 0.9rem;
	font-family: 'Inter', 'Segoe UI', sans-serif;
	text-transform: uppercase;
	letter-spacing: 0.8px;
	text-rendering: optimizeLegibility;
	-webkit-font-smoothing: antialiased;
}

.bg-primary {
	background: linear-gradient(45deg, var(--accent-amethyst), var(--accent-purple)) !important;
}

/* Animation for modal appearance */
@keyframes modalSlideIn {
	from {
		opacity: 0;
		transform: scale(0.9) translateY(-20px);
	}
	to {
		opacity: 1;
		transform: scale(1) translateY(0);
	}
}

.modal:not(.hidden) .modal-content {
	animation: modalSlideIn 0.3s ease;
}

/* Custom scrollbar */
::-webkit-scrollbar {
	width: 10px;
}

::-webkit-scrollbar-track {
	background: rgba(0,0,0,0.2);
	border-radius: 5px;
}

::-webkit-scrollbar-thumb {
	background: linear-gradient(180deg, var(--accent-sapphire), var(--accent-amethyst));
	border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
	background: linear-gradient(180deg, var(--accent-amethyst), var(--accent-violet));
}

@media (max-width: 768px) {
	.header h1 {
		font-size: 2.5rem;
	}
	
	.card {
		padding: 2rem;
	}
	
	.actions {
		flex-direction: column;
	}
	
	.manual-input {
		flex-direction: column;
	}
	
	.grid {
		grid-template-columns: 1fr;
	}
	
	.result .kv {
		grid-template-columns: 1fr;
		gap: 0.75rem;
		text-align: center;
	}
	
	.modal {
		padding: 1rem;
		align-items: flex-start;
		padding-top: 2rem;
	}
	
	.modal-content {
		padding: 1.5rem;
		margin: 0;
		max-height: calc(100vh - 2rem);
		width: 100%;
		max-width: none;
	}
}
	</style>
	<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5.0.5/dist/tesseract.min.js"></script>
</head>
<body>
	<header class="header text-center">
		<div class="container">
			<h1><i class="fas fa-car btn-icon"></i>Car Plate Scanner</h1>
			<p><i class="fas fa-info-circle btn-icon"></i>Scan a vehicle number plate or type it to fetch owner details</p>
			<div class="mt-3">
				<a href="face_scanner.php" class="btn btn-camera">
					<i class="fas fa-face-smile btn-icon"></i>Go to Face Scanner
				</a>
			</div>
		</div>
	</header>

	<main class="container">
		<div class="row g-4">
			<div class="col-lg-6">
				<div class="card">
					<h2><i class="fas fa-video btn-icon"></i>Scan with Camera</h2>
			<div class="scanner">
				<video id="video" autoplay playsinline></video>
				<div class="roi" aria-hidden="true"></div>
				<canvas id="captureCanvas" style="display:none;"></canvas>
			</div>
			<div class="actions">
						<button id="startCameraBtn" class="btn btn-camera">
							<i class="fas fa-play-circle btn-icon"></i>Start Camera
						</button>
						<button id="stopCameraBtn" class="btn btn-stop" disabled>
							<i class="fas fa-stop-circle btn-icon"></i>Stop Camera
						</button>
						<button id="captureBtn" class="btn btn-capture" disabled>
							<i class="fas fa-camera-retro btn-icon"></i>Capture & OCR
						</button>
					</div>
					<p class="hint"><i class="fas fa-lightbulb btn-icon"></i>Tip: hold plate straight, good lighting, fill frame</p>
				</div>
			</div>
			
			<div class="col-lg-6">
				<div class="card">
					<h2><i class="fas fa-edit btn-icon"></i>Or Enter Manually</h2>
			<div class="manual-input">
						<input type="text" id="plateInput" class="form-control" placeholder="Enter plate (e.g., ABC1234)" />
						<button id="searchBtn" class="btn btn-search">
							<i class="fas fa-search-plus btn-icon"></i>Search
						</button>
			</div>
			<div id="ocrOutput" class="ocr-output"></div>
				</div>
			</div>

			<div class="col-12">
				<div class="card">
					<h2><i class="fas fa-plus-square btn-icon"></i>Register New Vehicle</h2>
			<form id="registerForm">
				<div class="grid">
							<label>
								<i class="fas fa-id-card btn-icon"></i>Plate Number
								<input name="plate_number" class="form-control" required />
					</label>
							<label>
								<i class="fas fa-user btn-icon"></i>Owner Name
								<input name="owner_name" class="form-control" required />
					</label>
							<label>
								<i class="fas fa-phone btn-icon"></i>Phone Number
								<input name="phone_number" class="form-control" />
					</label>
							<label>
								<i class="fas fa-user-tag btn-icon"></i>Role
								<select name="role" class="form-select" required>
							<option value="student">Student</option>
							<option value="staff">Staff</option>
						</select>
					</label>
							<label>
								<i class="fas fa-graduation-cap btn-icon"></i>Class Name
								<input name="class_name" class="form-control" />
					</label>
							<label>
								<i class="fas fa-info btn-icon"></i>Other Details
								<input name="other_details" class="form-control" />
					</label>
				</div>
						<div class="mt-3">
							<button type="submit" class="btn btn-register">
								<i class="fas fa-user-check btn-icon"></i>Register
							</button>
						</div>
			</form>
			<div id="registerMsg" class="msg"></div>
				</div>
			</div>

			<div class="col-12">
				<div class="card">
					<h2><i class="fas fa-clock btn-icon"></i>Recent Vehicles</h2>
					<div class="table-responsive">
						<table id="recentTable" class="table">
					<thead>
						<tr>
									<th><i class="fas fa-id-card btn-icon"></i>Plate</th>
									<th><i class="fas fa-user btn-icon"></i>Owner</th>
									<th><i class="fas fa-user-tag btn-icon"></i>Role</th>
									<th><i class="fas fa-phone btn-icon"></i>Phone</th>
									<th><i class="fas fa-graduation-cap btn-icon"></i>Class</th>
									<th><i class="fas fa-calendar btn-icon"></i>Created</th>
									<th><i class="fas fa-cogs btn-icon"></i>Actions</th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
			</div>
					<p class="hint"><i class="fas fa-info-circle btn-icon"></i>Latest 50 by default.</p>
				</div>
			</div>
		</div>
	</main>

	<div id="resultModal" class="modal hidden">
		<div class="modal-content">
			<div class="modal-header">
				<h3 class="modal-title"><i class="fas fa-user-circle btn-icon"></i>Owner Details</h3>
				<span id="closeModal" class="close">&times;</span>
			</div>
			<div class="modal-body">
			<div id="result" class="result"></div>
			</div>
		</div>
	</div>

	<script src="main.js"></script>
</body>
</html>
