<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Face Scanner - Car Plate System</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" id="ui-framework-css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		body {
			font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			background: #ffffff;
			color: var(--text-secondary);
			font-weight: 500;
			font-size: 16px;
			line-height: 1.6;
			min-height: 100vh;
		}

		.header {
			background: #ffffff;
			border-bottom: 2px solid #e5e7eb;
			padding: 3rem 0;
			margin-bottom: 3rem;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}

		.header h1 {
			color: var(--text-primary);
			font-weight: 800;
			font-size: 2.5rem;
			margin-bottom: 0.5rem;
		}

		.header p {
			color: var(--text-muted);
			font-size: 1.1rem;
			font-weight: 500;
			margin: 0;
		}

		.btn-icon {
			margin-right: 0.75rem;
			font-size: 1.1em;
		}

		.card {
			background: #ffffff;
			border: 2px solid #e5e7eb;
			border-radius: 15px;
			padding: 2rem;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
			transition: all 0.2s ease;
		}

		.card:hover {
			transform: translateY(-2px);
			box-shadow: 0 6px 20px rgba(0,0,0,0.3);
		}

		.card h2 {
			color: var(--text-primary);
			font-weight: 700;
			font-size: 1.5rem;
			margin-bottom: 1.5rem;
			border-bottom: 2px solid var(--accent-sapphire);
			padding-bottom: 0.5rem;
		}

		.scanner {
			position: relative;
			width: 100%;
			height: 300px;
			background: #000;
			border-radius: 10px;
			overflow: hidden;
			border: 2px solid var(--accent-sapphire);
			box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
		}

		.scanner:hover {
			border-color: var(--accent-emerald);
		}

		.scanner video {
			width: 100%;
			height: 100%;
			object-fit: cover;
			filter: brightness(1.1) contrast(1.1);
			background: transparent !important;
			z-index: 1;
		}

		.roi {
			position: absolute;
			top: 50%;
			left: 50%;
			transform: translate(-50%, -50%);
			width: 250px;
			height: 250px;
			border: 2px solid rgba(0, 212, 170, 0.4);
			border-radius: 50%;
			pointer-events: none;
			animation: pulseGlow 2s infinite;
			background: transparent;
			z-index: 2;
		}

		@keyframes pulseGlow {
			0%, 100% { 
				opacity: 0.4; 
			}
			50% { 
				opacity: 0.7; 
			}
		}

		.actions {
			display: flex;
			gap: 1.5rem;
			flex-wrap: wrap;
			margin-top: 2rem;
			margin-bottom: 1.5rem;
			justify-content: center;
		}

		.btn {
			padding: 0.8rem 1.5rem;
			border: none;
			border-radius: 20px;
			font-weight: 600;
			font-size: 0.9rem;
			transition: all 0.2s ease;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
		}

		.btn:hover {
			transform: translateY(-1px);
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
		}

		.btn-camera {
			background: linear-gradient(45deg, var(--accent-sapphire), var(--accent-emerald-dark));
			color: white;
		}

		.btn-camera:hover {
			background: linear-gradient(45deg, var(--accent-emerald-dark), var(--accent-sapphire));
			color: white;
		}

		.btn-stop {
			background: linear-gradient(45deg, var(--accent-ruby), var(--accent-orange));
			color: white;
		}

		.btn-stop:hover {
			background: linear-gradient(45deg, var(--accent-orange), var(--accent-ruby));
			color: white;
		}

		.btn-capture {
			background: linear-gradient(45deg, var(--accent-emerald), var(--accent-mint));
			color: white;
		}

		.btn-capture:hover {
			background: linear-gradient(45deg, var(--accent-mint), var(--accent-emerald));
			color: white;
		}

		.btn-register {
			background: linear-gradient(45deg, var(--accent-amethyst), var(--accent-purple));
			color: white;
		}

		.btn-register:hover {
			background: linear-gradient(45deg, var(--accent-purple), var(--accent-amethyst));
			color: white;
		}

		.btn:disabled {
			opacity: 0.4;
			cursor: not-allowed;
			transform: none !important;
		}

		.hint {
			color: var(--text-muted);
			font-size: 0.9rem;
			font-style: italic;
			margin-top: 1rem;
			text-align: center;
			padding: 0.8rem;
			background: #f9fafb;
			border-radius: 8px;
			border-left: 3px solid var(--accent-sapphire);
		}

		.form-control {
			background: #ffffff;
			border: 2px solid #d1d5db;
			color: var(--text-secondary);
			border-radius: 10px;
			padding: 0.8rem 1rem;
			transition: all 0.2s ease;
			font-size: 0.9rem;
			font-weight: 500;
		}

		.form-control:focus {
			background: #ffffff;
			border-color: var(--accent-sapphire);
			color: var(--text-secondary);
			box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
			outline: none;
		}

		.form-control::placeholder {
			color: var(--text-muted);
			font-weight: 500;
			opacity: 0.8;
		}

		/* Specific styling for select dropdown */
		select.form-control {
			background: #ffffff !important;
			color: #000000 !important;
			border: 2px solid #007bff !important;
			font-weight: 600 !important;
		}

		select.form-control option {
			background: #ffffff !important;
			color: #000000 !important;
			font-weight: 600 !important;
			padding: 0.5rem !important;
		}

		select.form-control:focus {
			background: #ffffff !important;
			color: #000000 !important;
			border-color: #0056b3 !important;
			box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.25) !important;
		}

		label {
			color: var(--text-secondary);
			font-weight: 500;
			margin-bottom: 0.5rem;
			display: block;
			font-size: 1rem;
		}

		/* Specific styling for Role label */
		label:has(select[name="role"]) {
			color: #ffffff !important;
			font-weight: 600 !important;
			font-size: 1.1rem !important;
		}

		.face-registration {
			margin-top: 1.5rem;
		}

		.face-preview {
			text-align: center;
			margin-top: 1.5rem;
		}

		.face-preview img {
			border-radius: 50%;
			border: 4px solid transparent;
			border-image: linear-gradient(135deg, var(--accent-primary), var(--accent-tertiary)) 1;
			box-shadow: 0 8px 25px var(--shadow-primary);
		}

		.msg {
			margin-top: 1.5rem;
			padding: 1.5rem;
			border-radius: 15px;
			font-weight: 600;
			background: #f9fafb;
			border-left: 5px solid var(--accent-sapphire);
		}

		.modal-content {
			background: #ffffff;
			border: 2px solid #e5e7eb;
			border-radius: 15px;
			padding: 1.5rem;
			max-width: 500px;
			width: 90%;
			max-height: 80vh;
			overflow-y: auto;
			box-shadow: 0 10px 30px rgba(0,0,0,0.2);
			margin: auto;
		}

		.modal-header {
			border-bottom: 2px solid #e5e7eb;
			margin-bottom: 1rem;
			padding-bottom: 0.8rem;
		}

		.modal-title {
			color: var(--text-primary);
			font-weight: 700;
			font-size: 1.4rem;
			margin: 0;
		}

		.btn-close {
			filter: invert(1);
			opacity: 0.7;
		}

		.btn-close:hover {
			opacity: 1;
		}

		.kv {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 0.8rem 0;
			border-bottom: 1px solid #e5e7eb;
		}

		.kv:hover {
			background: #f9fafb;
			padding-left: 0.5rem;
			padding-right: 0.5rem;
			border-radius: 5px;
		}

		.kv:last-child {
			border-bottom: none;
		}

		.kv span {
			color: var(--text-secondary);
			font-weight: 500;
			font-size: 1rem;
		}

		.kv div {
			color: var(--text-primary);
			font-weight: 600;
			font-size: 1rem;
		}

		.badge {
			font-size: 0.8rem;
			padding: 0.5rem 1rem;
			border-radius: 15px;
			font-weight: 600;
			background: var(--accent-emerald);
			color: white;
		}

		.toast {
			position: fixed;
			top: 30px;
			right: 30px;
			z-index: 1050;
			min-width: 350px;
			padding: 1.5rem 2rem;
			border-radius: 15px;
			color: white;
			font-weight: 600;
			box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
			animation: slideInBounce 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
			backdrop-filter: blur(20px);
		}

		@keyframes slideInBounce {
			0% { 
				transform: translateX(100%) scale(0.3); 
				opacity: 0; 
			}
			50% { 
				transform: translateX(-10%) scale(1.05); 
				opacity: 0.8; 
			}
			100% { 
				transform: translateX(0) scale(1); 
				opacity: 1; 
			}
		}

		.toast.success { 
			background: linear-gradient(135deg, rgba(76, 175, 80, 0.9), rgba(69, 160, 73, 0.9));
			border-left: 5px solid #4caf50;
		}
		.toast.error { 
			background: linear-gradient(135deg, rgba(244, 67, 54, 0.9), rgba(211, 47, 47, 0.9));
			border-left: 5px solid #f44336;
		}
		.toast.warning { 
			background: linear-gradient(135deg, rgba(255, 152, 0, 0.9), rgba(245, 124, 0, 0.9));
			border-left: 5px solid #ff9800;
		}
		.toast.info { 
			background: linear-gradient(135deg, rgba(33, 150, 243, 0.9), rgba(25, 118, 210, 0.9));
			border-left: 5px solid #2196f3;
		}

		.nav-link {
			color: var(--text-secondary);
			text-decoration: none;
			padding: 0.8rem 1.5rem;
			border-radius: 10px;
			transition: all 0.2s ease;
			font-weight: 500;
			background: rgba(0, 212, 170, 0.1);
			border: 2px solid transparent;
		}

		.nav-link:hover {
			color: var(--accent-emerald);
			background: rgba(0, 212, 170, 0.2);
			border-color: var(--accent-emerald);
			transform: translateY(-1px);
		}

		/* Strong CSS overrides for table visibility */
		.table {
			background: #ffffff !important;
			color: var(--text-primary) !important;
		}

		.table th {
			background: #f3f4f6 !important;
			border-color: #e5e7eb !important;
			color: var(--text-primary) !important;
			font-weight: 600 !important;
		}

		.table td {
			border-color: #e5e7eb !important;
			color: var(--text-primary) !important;
			vertical-align: middle !important;
			background: #ffffff !important;
		}

		.table td strong {
			color: var(--text-primary) !important;
			font-weight: bold !important;
		}

		.table td .badge {
			color: white !important;
			background-color: #007bff !important;
		}

		.table tbody tr {
			background: #ffffff !important;
		}

		.table tbody tr:hover {
			background: #f9fafb !important;
		}

		.table tbody tr:hover td {
			color: var(--text-primary) !important;
		}

		.table tbody tr:hover td strong {
			color: var(--text-primary) !important;
		}

		/* Additional UI framework overrides */
		.table-responsive {
			background: var(--bg-card) !important;
		}

		.table-responsive .table {
			margin-bottom: 0 !important;
		}

		/* Force text visibility */
		#facesTable td,
		#facesTable th,
		#facesTable strong,
		#facesTable span {
			color: var(--text-primary) !important;
		}

		#facesTable th {
			color: var(--text-secondary) !important;
		}

		#facesTable .badge {
			color: white !important;
		}

		.face-image {
			width: 50px;
			height: 50px;
			border-radius: 50%;
			object-fit: cover;
			border: 2px solid var(--accent-primary);
		}

		/* Minimal visibility fix - only for critical elements */
		body, html {
			background: #ffffff !important;
			color: #1f2937 !important;
			visibility: visible !important;
			opacity: 1 !important;
		}
		
		.card, .header {
			background: #ffffff !important;
			color: #1f2937 !important;
			visibility: visible !important;
			opacity: 1 !important;
		}
		
		h1, h2, h3, h4, h5, h6, p, span, div, label {
			color: #1f2937 !important;
			visibility: visible !important;
			opacity: 1 !important;
		}

		@media (max-width: 768px) {
			.header h1 {
				font-size: 2rem;
			}
			
			.actions {
				flex-direction: column;
			}
			
			.btn {
				width: 100%;
				margin-bottom: 0.5rem;
			}
		}
	</style>
	<script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.14/dist/face-api.min.js"></script>
	<script>
		// Fallback face-api.js loading
		if (typeof faceapi === 'undefined') {
			console.log('Primary face-api.js failed, trying fallback...');
			const script = document.createElement('script');
			script.src = 'https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js';
			script.onload = () => {
				console.log('Fallback face-api.js loaded successfully');
			};
			script.onerror = () => {
				console.error('Both face-api.js CDNs failed to load');
			};
			document.head.appendChild(script);
		}
	</script>
</head>
<body>
	<header class="header text-center">
		<div class="container">
			<h1><i class="fas fa-user-circle btn-icon"></i>Face Scanner</h1>
			<p><i class="fas fa-info-circle btn-icon"></i>Register and recognize faces for vehicle access control</p>
			<div class="mt-3">
				<a href="index.php" class="nav-link">
					<i class="fas fa-car btn-icon"></i>Back to Car Plate Scanner
				</a>
			</div>
		</div>
	</header>

	<main class="container">
		<div class="row g-4">
			<div class="col-lg-6">
				<div class="card">
					<h2><i class="fas fa-video btn-icon"></i>Face Recognition</h2>
					<div class="scanner">
						<video id="faceVideo" autoplay playsinline></video>
						<div class="roi" aria-hidden="true"></div>
						<canvas id="faceCanvas" style="display:none;"></canvas>
					</div>
					<div class="actions">
						<button id="startFaceBtn" class="btn btn-camera">
							<i class="fas fa-video btn-icon"></i>Start Face Scan
						</button>
						<button id="stopFaceBtn" class="btn btn-stop" disabled>
							<i class="fas fa-stop btn-icon"></i>Stop Camera
						</button>
						<button id="captureFaceBtn" class="btn btn-capture" disabled>
							<i class="fas fa-camera btn-icon"></i>Capture & Recognize 
						</button>
						<button id="scanFaceBtn" class="btn btn-camera" disabled>
							<i class="fas fa-search btn-icon"></i>Scan Face
						</button>
					</div>
					<p class="hint"><i class="fas fa-lightbulb btn-icon"></i>Tip: Look directly at camera, good lighting, clear face</p>
				</div>
			</div>
			
			<div class="col-lg-6">
				<div class="card">
					<h2><i class="fas fa-user-plus btn-icon"></i>Register New Face</h2>
					<form id="registerForm">
						<div class="mb-3">
							<label>
								<i class="fas fa-car btn-icon"></i>License Plate Number
								<input name="plate_number" class="form-control" placeholder="Enter plate number (e.g., ABC1234)" required />
							</label>
						</div>
						<div class="mb-3">
							<label>
								<i class="fas fa-user-circle btn-icon"></i>Owner Name
								<input name="owner_name" class="form-control" placeholder="Enter owner name" required />
							</label>
						</div>
						<div class="mb-3">
							<label>
								<i class="fas fa-mobile-alt btn-icon"></i>Phone Number
								<input name="phone_number" class="form-control" placeholder="Enter phone number" />
							</label>
						</div>
						<div class="mb-3">
							<label>
								<i class="fas fa-user-tie btn-icon"></i>Role
								<select name="role" class="form-control">
									<option value="student">Student</option>
									<option value="staff">Staff</option>
								</select>
							</label>
						</div>
						<div class="mb-3">
							<label>
								<i class="fas fa-school btn-icon"></i>Class Name
								<input name="class_name" class="form-control" placeholder="Enter class name" />
							</label>
						</div>
						<div class="mb-3">
							<label>
								<i class="fas fa-sticky-note btn-icon"></i>Other Details
								<input name="other_details" class="form-control" placeholder="Enter additional details" />
							</label>
						</div>
						<div class="mt-3">
							<button type="button" id="registerWithFaceBtn" class="btn btn-register">
								<i class="fas fa-user-plus btn-icon"></i>Register Face
							</button>
						</div>
					</form>
					<div id="registerMsg" class="msg"></div>
				</div>
			</div>
		</div>
		
		<!-- Registered Faces List -->
		<div class="row g-4 mt-4">
			<div class="col-12">
				<div class="card">
					<h2><i class="fas fa-history btn-icon"></i>Register Faces</h2>
					<div class="table-responsive">
						<table id="facesTable" class="table">
							<thead>
								<tr>
									<th><i class="fas fa-image btn-icon"></i>Face Image</th>
									<th><i class="fas fa-id-card btn-icon"></i>Plate</th>
									<th><i class="fas fa-user btn-icon"></i>Owner</th>
									<th><i class="fas fa-user-tag btn-icon"></i>Role</th>
									<th><i class="fas fa-phone btn-icon"></i>Phone</th>
									<th><i class="fas fa-graduation-cap btn-icon"></i>Class</th>
									<th><i class="fas fa-calendar btn-icon"></i>Created</th>
								</tr>
							</thead>
							<tbody></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</main>

	<!-- Result Modal -->
	<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="resultModalLabel">
						<i class="fas fa-search btn-icon"></i>Face Recognition Result
					</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body" id="result">
					<!-- Result content will be inserted here -->
				</div>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" id="ui-framework-js"></script>
	<script>
		// Face Scanner elements
		const faceVideo = document.getElementById('faceVideo');
		const startFaceBtn = document.getElementById('startFaceBtn');
		const stopFaceBtn = document.getElementById('stopFaceBtn');
		const captureFaceBtn = document.getElementById('captureFaceBtn');
		const scanFaceBtn = document.getElementById('scanFaceBtn');
		const faceCanvas = document.getElementById('faceCanvas');
		const registerWithFaceBtn = document.getElementById('registerWithFaceBtn');
		const registerForm = document.getElementById('registerForm');
		const registerMsg = document.getElementById('registerMsg');
		const facesTable = document.getElementById('facesTable');

		const modal = document.getElementById('resultModal');
		const resultEl = document.getElementById('result');

		// Face Scanner functionality
		let faceStream = null;
		let faceModelsLoaded = false;
		let capturedFaceData = null;

		// Initialize face-api.js models
		async function loadFaceModels() {
			try {
				createToast('Loading face recognition models...', 'info', 3000);
				
				// Try alternative CDN paths for face-api.js models
				const modelPaths = [
					'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.14/model/',
					'https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/weights/',
					'https://unpkg.com/face-api.js@0.22.2/weights/'
				];
				
				let modelsLoaded = false;
				
				for (const basePath of modelPaths) {
					try {
						console.log(`Trying to load models from: ${basePath}`);
						
						await Promise.all([
							faceapi.nets.tinyFaceDetector.loadFromUri(basePath),
							faceapi.nets.faceLandmark68Net.loadFromUri(basePath),
							faceapi.nets.faceRecognitionNet.loadFromUri(basePath),
							faceapi.nets.faceExpressionNet.loadFromUri(basePath)
						]);
						
						modelsLoaded = true;
						console.log(`Models loaded successfully from: ${basePath}`);
						break;
					} catch (pathError) {
						console.warn(`Failed to load from ${basePath}:`, pathError.message);
						continue;
					}
				}
				
				if (modelsLoaded) {
					faceModelsLoaded = true;
					createToast('Face recognition models loaded successfully', 'success', 3000);
					console.log('Face models loaded successfully');
				} else {
					throw new Error('All model loading attempts failed');
				}
				
			} catch (error) {
				console.error('Error loading face models:', error);
				createToast('Failed to load face recognition models. Face detection may not work properly.', 'error', 5000);
				
				// Set a flag to indicate models failed to load but allow basic functionality
				faceModelsLoaded = false;
			}
		}

		// Start face camera
		async function startFaceCamera() {
			try {
				console.log('Starting face camera...');
				createToast('Starting face camera...', 'info', 2000);
				
				// Check if getUserMedia is supported
				if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
					throw new Error('getUserMedia is not supported in this browser');
				}
				
				// Request camera access
				faceStream = await navigator.mediaDevices.getUserMedia({ 
					video: { 
						facingMode: 'user',
						width: { ideal: 640 },
						height: { ideal: 480 }
					}, 
					audio: false 
				});
				
				console.log('Camera stream obtained:', faceStream);
				faceVideo.srcObject = faceStream;
				
				// Wait for video to load
				faceVideo.onloadedmetadata = () => {
					console.log('Video metadata loaded');
					captureFaceBtn.disabled = false;
					scanFaceBtn.disabled = false;
					stopFaceBtn.disabled = false;
					
					// Ensure video is bright and clear
					faceVideo.style.filter = 'brightness(1.3) contrast(1.2) saturate(1.1)';
					faceVideo.style.background = 'transparent';
					
					createToast('Face camera started successfully', 'success', 3000);
				};
				
				// Add event listeners to monitor video stream
				faceVideo.onloadstart = () => {
					console.log('Video stream started');
				};
				
				faceVideo.oncanplay = () => {
					console.log('Video can play');
				};
				
				faceVideo.onerror = (error) => {
					console.error('Video error:', error);
					createToast('Video stream error occurred', 'error', 4000);
				};
				
				// Monitor stream tracks
				faceStream.getVideoTracks().forEach(track => {
					track.onended = () => {
						console.log('Video track ended');
						createToast('Camera stream ended unexpectedly', 'warning', 4000);
						// Auto-restart camera if it ends unexpectedly
						setTimeout(() => {
							if (!faceStream) {
								console.log('Auto-restarting camera...');
								startFaceCamera();
							}
						}, 2000);
					};
				});
				
			} catch (error) {
				console.error('Camera access error:', error);
				let errorMessage = 'Could not access face camera: ';
				
				if (error.name === 'NotAllowedError') {
					errorMessage += 'Camera permission denied. Please allow camera access and refresh the page.';
				} else if (error.name === 'NotFoundError') {
					errorMessage += 'No camera found. Please connect a camera.';
				} else if (error.name === 'NotSupportedError') {
					errorMessage += 'Camera not supported. Please use HTTPS or localhost.';
				} else {
					errorMessage += error.message;
				}
				
				createToast(errorMessage, 'error', 8000);
			}
		}

		// Stop face camera
		function stopFaceCamera() {
			try {
				if (faceStream) {
					for (const track of faceStream.getTracks()) {
						track.stop();
					}
				}
				createToast('Face camera stopped', 'info', 2000);
			} finally {
				faceVideo.srcObject = null;
				faceStream = null;
				captureFaceBtn.disabled = true;
				scanFaceBtn.disabled = true;
				stopFaceBtn.disabled = true;
			}
		}


		// Capture face for recognition
		async function captureFace() {
			if (!faceStream || !faceModelsLoaded) {
				createToast('Face camera not ready or models not loaded', 'warning', 3000);
				return;
			}
			
			const { videoWidth: w, videoHeight: h } = faceVideo;
			faceCanvas.width = w;
			faceCanvas.height = h;
			const ctx = faceCanvas.getContext('2d', { willReadFrequently: true });
			ctx.drawImage(faceVideo, 0, 0, w, h);
			
			try {
				createToast('Detecting face...', 'info', 3000);
				
				// Detect faces
				const detections = await faceapi.detectAllFaces(faceCanvas, new faceapi.TinyFaceDetectorOptions())
					.withFaceLandmarks()
					.withFaceDescriptors();
				
				if (detections.length === 0) {
					createToast('No face detected. Please ensure your face is visible.', 'warning', 4000);
					return;
				}
				
				if (detections.length > 1) {
					createToast('Multiple faces detected. Please ensure only one face is visible.', 'warning', 4000);
					return;
				}
				
				const face = detections[0];
				const faceDescriptor = face.descriptor;
				
				// Try to recognize the face
				createToast('Recognizing face...', 'info', 3000);
				
				const response = await fetch('api_face.php?action=recognize_face', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({ 
						face_encoding: Array.from(faceDescriptor),
						threshold: 0.6
					})
				});
				
				const result = await response.json();
				
				if (result.success && result.found) {
					createToast(`Face recognized: ${result.face_data.owner_name}`, 'success', 4000);
					showModalHtml(renderFaceData(result.face_data));
				} else {
					createToast('Face not recognized. Please register this face first.', 'warning', 4000);
					showModalHtml(`
						<div class="text-center">
							<i class="fas fa-user-slash btn-icon" style="font-size: 2rem; color: var(--text-muted);"></i>
							<h4 style="color: var(--text-primary); margin: 1rem 0;">Face Not Recognized</h4>
							<p style="color: var(--text-muted);">This face is not registered in the system.</p>
							<p style="color: var(--text-muted); font-size: 0.9rem;">Please register this face first.</p>
						</div>
					`);
				}
				
			} catch (error) {
				console.error('Face recognition error:', error);
				createToast('Face recognition failed: ' + error.message, 'error', 5000);
			}
		}

		// Scan face (optimized version with loading indicators)
		let isScanning = false; // Prevent multiple simultaneous scans
		
		async function scanFace() {
			// Prevent multiple simultaneous scans
			if (isScanning) {
				createToast('Scan already in progress, please wait...', 'warning', 2000);
				return;
			}
			
			if (!faceStream || !faceModelsLoaded) {
				createToast('Face camera not ready or models not loaded', 'warning', 3000);
				return;
			}
			
			// Set scanning flag and update button
			isScanning = true;
			const originalText = scanFaceBtn.innerHTML;
			scanFaceBtn.disabled = true;
			scanFaceBtn.innerHTML = '<i class="fas fa-spinner fa-spin btn-icon"></i>Scanning...';
			
			try {
				createToast('Starting face scan...', 'info', 2000);
				
				const { videoWidth: w, videoHeight: h } = faceVideo;
				faceCanvas.width = w;
				faceCanvas.height = h;
				const ctx = faceCanvas.getContext('2d', { willReadFrequently: true });
				ctx.drawImage(faceVideo, 0, 0, w, h);
				
				createToast('Detecting face...', 'info', 2000);
				
				// Detect faces with optimized options
				const detections = await faceapi.detectAllFaces(faceCanvas, new faceapi.TinyFaceDetectorOptions({
					inputSize: 320, // Smaller input size for faster processing
					scoreThreshold: 0.5 // Higher threshold for better accuracy
				}))
				.withFaceLandmarks()
				.withFaceDescriptors();
				
				if (detections.length === 0) {
					createToast('No face detected. Please ensure your face is visible.', 'warning', 3000);
					return;
				}
				
				if (detections.length > 1) {
					createToast('Multiple faces detected. Please ensure only one face is visible.', 'warning', 3000);
					return;
				}
				
				const face = detections[0];
				const faceDescriptor = face.descriptor;
				
				createToast('Recognizing face...', 'info', 2000);
				
				// Try to recognize the face
				const response = await fetch('api_face.php?action=recognize_face', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({ 
						face_encoding: Array.from(faceDescriptor),
						threshold: 0.6
					})
				});
				
				const result = await response.json();
				
				if (result.success && result.found) {
					createToast(`Face recognized: ${result.face_data.owner_name}`, 'success', 3000);
					showModalHtml(renderFaceData(result.face_data));
				} else {
					createToast('Face not recognized. Please register this face first.', 'warning', 3000);
					showModalHtml(`
						<div class="text-center">
							<i class="fas fa-user-slash btn-icon" style="font-size: 2rem; color: var(--text-muted);"></i>
							<h4 style="color: var(--text-primary); margin: 1rem 0;">Face Not Recognized</h4>
							<p style="color: var(--text-muted);">This face is not registered in the system.</p>
							<p style="color: var(--text-muted); font-size: 0.9rem;">Please register this face first.</p>
						</div>
					`);
				}
				
			} catch (error) {
				console.error('Face scan error:', error);
				createToast('Face scan failed: ' + error.message, 'error', 4000);
			} finally {
				// Reset scanning state
				isScanning = false;
				scanFaceBtn.disabled = false;
				scanFaceBtn.innerHTML = '<i class="fas fa-search btn-icon"></i>Scan Face';
			}
		}

		// Register vehicle with face
		let isRegistering = false; // Prevent duplicate submissions
		
		async function registerWithFace() {
			// Prevent duplicate submissions
			if (isRegistering) {
				createToast('Registration in progress, please wait...', 'warning', 2000);
				return;
			}
			
			// Check if face camera is ready and models are loaded
			if (!faceStream || !faceModelsLoaded) {
				createToast('Please start face camera and wait for models to load', 'warning', 3000);
				return;
			}
			
			const formData = new FormData(registerForm);
			const payload = Object.fromEntries(formData.entries());
			
			// Validate required fields
			if (!payload.plate_number || !payload.owner_name) {
				createToast('Please fill in all required fields (Plate Number and Owner Name)', 'warning', 3000);
				// Reset registering state
				isRegistering = false;
				registerWithFaceBtn.disabled = false;
				registerWithFaceBtn.innerHTML = '<i class="fas fa-user-plus btn-icon"></i>Register Face';
				return;
			}
			
			// Set registering flag
			isRegistering = true;
			registerWithFaceBtn.disabled = true;
			registerWithFaceBtn.innerHTML = '<i class="fas fa-spinner fa-spin btn-icon"></i>Registering...';
			
			// Capture face data first
			createToast('Capturing face for registration...', 'info', 2000);
			
			try {
				const { videoWidth: w, videoHeight: h } = faceVideo;
				faceCanvas.width = w;
				faceCanvas.height = h;
				const ctx = faceCanvas.getContext('2d', { willReadFrequently: true });
				ctx.drawImage(faceVideo, 0, 0, w, h);
				
				// Detect faces
				const detections = await faceapi.detectAllFaces(faceCanvas, new faceapi.TinyFaceDetectorOptions())
					.withFaceLandmarks()
					.withFaceDescriptors();
				
				if (detections.length === 0) {
					createToast('No face detected. Please ensure your face is visible.', 'warning', 4000);
					return;
				}
				
				if (detections.length > 1) {
					createToast('Multiple faces detected. Please ensure only one face is visible.', 'warning', 4000);
					return;
				}
				
				const face = detections[0];
				const faceDescriptor = face.descriptor;
				
				// Check for exact duplicate plate + owner combination first
				createToast('Checking for exact duplicates...', 'info', 2000);
				
				const exactDuplicateResponse = await fetch('api_face.php', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({
						action: 'check_exact_duplicate',
						plate_number: payload.plate_number,
						owner_name: payload.owner_name
					})
				});
				
				const exactDuplicateResult = await exactDuplicateResponse.json();
				
				if (exactDuplicateResult.success && exactDuplicateResult.is_duplicate) {
					const confirmMessage = `⚠️ Exact Duplicate Detected!\n\nPlate number '${payload.plate_number}' with owner '${payload.owner_name}' is already registered.\n\nDo you want to continue with registration anyway?`;
					
					if (!confirm(confirmMessage)) {
						createToast('Registration cancelled - exact duplicate detected', 'warning', 3000);
						// Reset registering state
						isRegistering = false;
						registerWithFaceBtn.disabled = false;
						registerWithFaceBtn.innerHTML = '<i class="fas fa-user-plus btn-icon"></i>Register Face';
						return;
					}
				}
				
				// Check for duplicate face before registration
				createToast('Checking for duplicate faces...', 'info', 2000);
				
				const duplicateCheckResponse = await fetch('api_face.php?action=check_duplicate_face', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({ 
						face_encoding: Array.from(faceDescriptor)
					})
				});
				
				const duplicateCheckData = await duplicateCheckResponse.json();
				
				if (duplicateCheckData.success && duplicateCheckData.is_duplicate) {
					// Show duplicate face warning
					const duplicateInfo = duplicateCheckData.duplicates[0];
					const warningMessage = `⚠️ Duplicate Face Detected!\n\nThis face is already registered for:\n• Plate: ${duplicateInfo.plate_number}\n• Owner: ${duplicateInfo.owner_name}\n• Confidence: ${(duplicateInfo.confidence * 100).toFixed(1)}%\n\nAre you sure you want to register this face again?`;
					
					if (!confirm(warningMessage)) {
						createToast('Face registration cancelled due to duplicate detection', 'warning', 4000);
						// Reset registering state
						isRegistering = false;
						registerWithFaceBtn.disabled = false;
						registerWithFaceBtn.innerHTML = '<i class="fas fa-user-plus btn-icon"></i>Register Face';
						return;
					}
				}
				
				// Generate unique face ID
				const faceId = 'face_' + payload.plate_number + '_' + Date.now();
				
				// Prepare registration data with all required fields
				const registrationData = {
					face_id: faceId,
					plate_number: payload.plate_number,
					owner_name: payload.owner_name,
					phone_number: payload.phone_number || '',
					role: payload.role || 'student',
					class_name: payload.class_name || '',
					other_details: payload.other_details || '',
					face_encoding: JSON.stringify(Array.from(faceDescriptor)),
					face_image: faceCanvas.toDataURL('image/jpeg', 0.8).split(',')[1], // Remove data:image/jpeg;base64, prefix
					created_at: new Date().toISOString()
				};
				
				createToast('Registering face...', 'info', 3000);
				
				const response = await fetch('api_face.php?action=register_face', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify(registrationData)
				});
				
				const data = await response.json();
				
				if (data.success) {
					createToast(`Face registered successfully for ${payload.plate_number}!`, 'success', 4000);
					registerMsg.textContent = 'Face registered successfully!';
					registerMsg.style.color = '#86efac';
					registerForm.reset();
					
					// Refresh the faces table
					loadRegisteredFaces();
					
					// Log the registered data for verification
					console.log('Face registration data sent:', registrationData);
					console.log('Server response:', data);
				} else {
					throw new Error(data.error || 'Failed to register face');
				}
				
			} catch (error) {
				console.error('Face registration error:', error);
				const errorMsg = 'Error: ' + error.message;
				createToast(errorMsg, 'error', 5000);
				registerMsg.textContent = errorMsg;
				registerMsg.style.color = '#fca5a5';
			} finally {
				// Reset registering state
				isRegistering = false;
				registerWithFaceBtn.disabled = false;
				registerWithFaceBtn.innerHTML = '<i class="fas fa-user-plus btn-icon"></i>Register Face';
			}
		}

		// Render face data
		function renderFaceData(faceData) {
			const html = `
				<div class="kv">
					<span><i class="fas fa-fingerprint btn-icon"></i>Face ID</span>
					<div><strong>${faceData.face_id}</strong></div>
				</div>
				<div class="kv">
					<span><i class="fas fa-car btn-icon"></i>Plate Number</span>
					<div><strong>${faceData.plate_number}</strong></div>
				</div>
				<div class="kv">
					<span><i class="fas fa-user-circle btn-icon"></i>Owner Name</span>
					<div><strong>${faceData.owner_name}</strong></div>
				</div>
				<div class="kv">
					<span><i class="fas fa-mobile-alt btn-icon"></i>Phone Number</span>
					<div>${faceData.phone_number || 'Not provided'}</div>
				</div>
				<div class="kv">
					<span><i class="fas fa-user-tie btn-icon"></i>Role</span>
					<div><span class="badge bg-primary">${faceData.role.toUpperCase()}</span></div>
				</div>
				<div class="kv">
					<span><i class="fas fa-school btn-icon"></i>Class Name</span>
					<div>${faceData.class_name || 'Not specified'}</div>
				</div>
				<div class="kv">
					<span><i class="fas fa-sticky-note btn-icon"></i>Other Details</span>
					<div>${faceData.other_details || 'No additional details'}</div>
				</div>
			`;
			return html;
		}

		// Show modal with HTML content
		function showModalHtml(html) {
			resultEl.innerHTML = html;
			const modalInstance = new window.bootstrap.Modal(modal);
			modalInstance.show();
			
			// Ensure modal is properly hidden after showing
			setTimeout(() => {
				if (modal.classList.contains('show')) {
					modal.style.display = 'block';
				} else {
					modal.style.display = 'none';
				}
			}, 100);
		}

		// Toast notification system
		function createToast(message, type = 'info', duration = 3000) {
			const toast = document.createElement('div');
			toast.className = `toast toast-${type}`;
			toast.innerHTML = `
				<div class="toast-content">
					<i class="fas fa-${getToastIcon(type)} btn-icon"></i>
					<span>${message}</span>
				</div>
			`;
			
			// Add styles if not already added
			if (!document.getElementById('toast-styles')) {
				const style = document.createElement('style');
				style.id = 'toast-styles';
				style.textContent = `
					.toast-container {
						position: fixed;
						top: 20px;
						right: 20px;
						z-index: 10000;
						display: flex;
						flex-direction: column;
						gap: 10px;
					}
					.toast {
						background: #ffffff;
						border: 2px solid #e5e7eb;
						border-radius: 15px;
						padding: 1rem 1.5rem;
						backdrop-filter: blur(20px);
						box-shadow: 0 10px 30px rgba(0,0,0,0.2);
						min-width: 300px;
						max-width: 400px;
						transform: translateX(100%);
						transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
						opacity: 0;
					}
					.toast.show {
						transform: translateX(0);
						opacity: 1;
					}
					.toast-success {
						border-color: rgba(81, 207, 102, 0.5);
					}
					.toast-error {
						border-color: rgba(255, 107, 107, 0.5);
					}
					.toast-warning {
						border-color: rgba(255, 212, 59, 0.5);
					}
					.toast-info {
						border-color: rgba(77, 171, 247, 0.5);
					}
					.toast-content {
						display: flex;
						align-items: center;
						gap: 0.75rem;
						color: #1f2937;
						font-weight: 500;
					}
					@media (max-width: 768px) {
						.toast-container {
							top: 10px;
							right: 10px;
							left: 10px;
						}
						.toast {
							min-width: auto;
							max-width: none;
						}
					}
				`;
				document.head.appendChild(style);
			}
			
			// Get or create toast container
			let container = document.querySelector('.toast-container');
			if (!container) {
				container = document.createElement('div');
				container.className = 'toast-container';
				document.body.appendChild(container);
			}
			
			container.appendChild(toast);
			
			// Show toast with animation
			setTimeout(() => toast.classList.add('show'), 100);
			
			// Auto close after duration
			setTimeout(() => {
				toast.classList.remove('show');
				setTimeout(() => toast.remove(), 300);
			}, duration);
			
			return toast;
		}

		function getToastIcon(type) {
			const icons = {
				success: 'check-circle',
				error: 'exclamation-circle',
				warning: 'exclamation-triangle',
				info: 'info-circle'
			};
			return icons[type] || 'info-circle';
		}

		// Load and display registered faces
		async function loadRegisteredFaces() {
			try {
				createToast('Loading registered faces...', 'info', 2000);
				
				const response = await fetch('api_face.php?action=list_faces');
				const data = await response.json();
				
				console.log('Faces API response:', data);
				
				if (data.success) {
					console.log('Faces data:', data.faces);
					displayFacesTable(data.faces);
					createToast(`Loaded ${data.faces.length} registered faces`, 'success', 2000);
				} else {
					throw new Error(data.error || 'Failed to load faces');
				}
				
			} catch (error) {
				console.error('Error loading faces:', error);
				createToast('Failed to load registered faces: ' + error.message, 'error', 4000);
			}
		}

		// Display faces in table
		function displayFacesTable(faces) {
			const tbody = facesTable.querySelector('tbody');
			tbody.innerHTML = '';
			
			console.log('Displaying faces:', faces);
			console.log('Table element:', facesTable);
			console.log('Tbody element:', tbody);
			
			if (faces.length === 0) {
				tbody.innerHTML = `
					<tr style="background: var(--bg-card) !important;">
						<td colspan="7" class="text-center" style="color: var(--text-primary) !important; padding: 2rem;">
							<i class="fas fa-user-plus btn-icon"></i>No registered faces found
						</td>
					</tr>
				`;
				return;
			}
			
			faces.forEach((face, index) => {
				console.log(`Processing face ${index}:`, face);
				const row = document.createElement('tr');
				row.style.background = 'var(--bg-card)';
				
				// Handle face image with better error checking
				let faceImageSrc = '';
				if (face.face_image && face.face_image !== 'null' && face.face_image !== 'undefined') {
					faceImageSrc = `data:image/jpeg;base64,${face.face_image}`;
					console.log(`Face ${index} has image data, length:`, face.face_image.length);
				} else {
					// Default avatar SVG
					faceImageSrc = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjUiIGN5PSIyNSIgcj0iMjUiIGZpbGw9IiMzMzMiLz4KPHBhdGggZD0iTTI1IDIwQzI3Ljc2MTQgMjAgMzAgMjIuMjM4NiAzMCAyNUMzMCAyNy43NjE0IDI3Ljc2MTQgMzAgMjUgMzBDMjIuMjM4NiAzMCAyMCAyNy43NjE0IDIwIDI1QzIwIDIyLjIzODYgMjIuMjM4NiAyMCAyNSAyMFoiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0xNSAzNUMyMCAzMCAzMCAzMCAzNSAzNUgzNUMyMCA0MCAxMCA0MCAxNSAzNVoiIGZpbGw9IndoaXRlIi8+Cjwvc3ZnPgo=';
					console.log(`Face ${index} using default avatar`);
				}
				
				row.innerHTML = `
					<td style="color: var(--text-primary) !important; background: var(--bg-card) !important;">
						<img src="${faceImageSrc}" 
							 class="face-image" 
							 alt="Face Image"
							 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjUiIGN5PSIyNSIgcj0iMjUiIGZpbGw9IiMzMzMiLz4KPHBhdGggZD0iTTI1IDIwQzI3Ljc2MTQgMjAgMzAgMjIuMjM4NiAzMCAyNUMzMCAyNy43NjE0IDI3Ljc2MTQgMzAgMjUgMzBDMjIuMjM4NiAzMCAyMCAyNy43NjE0IDIwIDI1QzIwIDIyLjIzODYgMjIuMjM4NiAyMCAyNSAyMFoiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0xNSAzNUMyMCAzMCAzMCAzMCAzNSAzNUgzNUMyMCA0MCAxMCA0MCAxNSAzNVoiIGZpbGw9IndoaXRlIi8+Cjwvc3ZnPgo='">
					</td>
					<td style="color: var(--text-primary) !important; background: var(--bg-card) !important;"><strong style="color: var(--text-primary) !important;">${face.plate_number || 'N/A'}</strong></td>
					<td style="color: var(--text-primary) !important; background: var(--bg-card) !important;">${face.owner_name || 'N/A'}</td>
					<td style="color: var(--text-primary) !important; background: var(--bg-card) !important;"><span class="badge bg-primary" style="color: white !important; background-color: #007bff !important;">${(face.role || 'STUDENT').toUpperCase()}</span></td>
					<td style="color: var(--text-primary) !important; background: var(--bg-card) !important;">${face.phone_number || 'N/A'}</td>
					<td style="color: var(--text-primary) !important; background: var(--bg-card) !important;">${face.class_name || 'N/A'}</td>
					<td style="color: var(--text-primary) !important; background: var(--bg-card) !important;">${face.created_at ? new Date(face.created_at).toLocaleDateString() : 'N/A'}</td>
				`;
				tbody.appendChild(row);
				console.log(`Added row for face ${index}`);
			});
			
			console.log('Table populated with', faces.length, 'faces');
			
			// Force style application
			setTimeout(() => {
				const allCells = facesTable.querySelectorAll('td, th');
				allCells.forEach(cell => {
					cell.style.color = 'var(--text-primary)';
					cell.style.background = 'var(--bg-card)';
				});
				console.log('Applied forced styles to', allCells.length, 'cells');
			}, 100);
		}

		// Event listeners
		startFaceBtn.addEventListener('click', startFaceCamera);
		stopFaceBtn.addEventListener('click', stopFaceCamera);
		captureFaceBtn.addEventListener('click', captureFace);
		scanFaceBtn.addEventListener('click', scanFace);
		registerWithFaceBtn.addEventListener('click', registerWithFace);

		// Debug: Check if elements are found
		console.log('Face Scanner elements found:');
		console.log('startFaceBtn:', startFaceBtn);
		console.log('faceVideo:', faceVideo);
		console.log('face-api available:', typeof faceapi !== 'undefined');

		// Check video element status
		function checkVideoStatus() {
			console.log('Video element status:');
			console.log('- srcObject:', faceVideo.srcObject);
			console.log('- readyState:', faceVideo.readyState);
			console.log('- paused:', faceVideo.paused);
			console.log('- ended:', faceVideo.ended);
			console.log('- error:', faceVideo.error);
			console.log('- videoWidth:', faceVideo.videoWidth);
			console.log('- videoHeight:', faceVideo.videoHeight);
			console.log('- filter:', faceVideo.style.filter);
			console.log('- background:', faceVideo.style.background);
		}

		// Fix video display issues
		function fixVideoDisplay() {
			console.log('Fixing video display...');
			
			// Reset video styles
			faceVideo.style.filter = 'brightness(1.3) contrast(1.2) saturate(1.1)';
			faceVideo.style.background = 'transparent';
			faceVideo.style.zIndex = '1';
			
			// Ensure scanner container has proper background
			const scanner = document.querySelector('.scanner');
			if (scanner) {
				scanner.style.background = '#000000';
			}
			
			// Force video refresh
			if (faceVideo.srcObject) {
				faceVideo.load();
			}
			
			console.log('Video display fixed');
		}

		// Monitor video status periodically
		setInterval(() => {
			if (faceVideo.srcObject && faceVideo.readyState === 0) {
				console.warn('Video stream appears to be stuck, attempting to restart...');
				createToast('Video stream issue detected, restarting camera...', 'warning', 3000);
				stopFaceCamera();
				setTimeout(() => {
					startFaceCamera();
				}, 1000);
			}
			
			// Check if video appears too dark and fix it
			if (faceVideo.srcObject && faceVideo.readyState >= 2) {
				const computedStyle = window.getComputedStyle(faceVideo);
				const filter = computedStyle.filter;
				
				// If filter is not bright enough, fix it
				if (!filter.includes('brightness(1.3)') || !filter.includes('contrast(1.2)')) {
					console.log('Video appears too dark, fixing display...');
					fixVideoDisplay();
				}
			}
		}, 5000); // Check every 5 seconds

		// Initialize face models on page load
		loadFaceModels();
		
		// Load registered faces on page load
		loadRegisteredFaces();
		
		// Gentle visibility fix - only for critical elements
		function gentleVisibilityFix() {
			console.log('Applying gentle visibility fix...');
			
			// Only fix body and html if they're hidden
			if (document.body.style.visibility === 'hidden' || document.body.style.opacity === '0') {
				document.body.style.background = '#ffffff';
				document.body.style.color = '#1f2937';
				document.body.style.visibility = 'visible';
				document.body.style.opacity = '1';
			}
			
			// Only fix cards if they're hidden
			const cards = document.querySelectorAll('.card');
			cards.forEach(card => {
				if (card.style.visibility === 'hidden' || card.style.opacity === '0') {
					card.style.background = '#ffffff';
					card.style.visibility = 'visible';
					card.style.opacity = '1';
				}
			});
			
			// Only fix text elements if they're hidden
			const textElements = document.querySelectorAll('h1, h2, h3, h4, h5, h6, p, span, div, label');
			textElements.forEach(el => {
				if (el.style.visibility === 'hidden' || el.style.opacity === '0') {
					el.style.color = '#1f2937';
					el.style.visibility = 'visible';
					el.style.opacity = '1';
				}
			});
			
			console.log('Gentle visibility fix applied');
		}
		
		// Clean up any forced styles that might be causing layout issues
		function cleanupForcedStyles() {
			console.log('Cleaning up forced styles...');
			
			// Remove forced display styles from all elements
			const allElements = document.querySelectorAll('*');
			allElements.forEach(el => {
				// Only remove forced styles if they were applied by our emergency fix
				if (el.style.display === 'block' && (el.tagName === 'SPAN' || el.tagName === 'I' || el.tagName === 'BUTTON')) {
					el.style.display = '';
				}
				if (el.style.background === 'rgba(255, 255, 255, 0.1)' && el.tagName === 'BUTTON') {
					el.style.background = '';
				}
			});
			
			// Ensure modal is properly hidden
			const modal = document.getElementById('resultModal');
			if (modal && !modal.classList.contains('show')) {
				modal.style.display = 'none';
				modal.style.visibility = '';
				modal.style.opacity = '';
			}
			
			console.log('Forced styles cleaned up');
		}
		
		// Apply gentle fix immediately
		gentleVisibilityFix();
		
		// Clean up forced styles after a short delay
		setTimeout(cleanupForcedStyles, 1000);
		
		// Apply gentle fix periodically only if needed
		setInterval(() => {
			// Only check if page appears black
			const bodyStyle = window.getComputedStyle(document.body);
			if (bodyStyle.visibility === 'hidden' || bodyStyle.opacity === '0') {
				console.log('Black screen detected, applying gentle fix...');
				gentleVisibilityFix();
			}
		}, 5000); // Check every 5 seconds
		
		// Check video status on page load
		setTimeout(checkVideoStatus, 2000);
	</script>
</body>
</html>
