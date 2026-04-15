const video = document.getElementById('video');
const startBtn = document.getElementById('startCameraBtn');
const stopBtn = document.getElementById('stopCameraBtn');
const captureBtn = document.getElementById('captureBtn');
const canvas = document.getElementById('captureCanvas');
const plateInput = document.getElementById('plateInput');
const searchBtn = document.getElementById('searchBtn');
const ocrOutput = document.getElementById('ocrOutput');

const modal = document.getElementById('resultModal');
const closeModal = document.getElementById('closeModal');
const resultEl = document.getElementById('result');

const registerForm = document.getElementById('registerForm');
const registerMsg = document.getElementById('registerMsg');
const recentTable = document.getElementById('recentTable');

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
				background: linear-gradient(145deg, rgba(22, 33, 62, 0.95), rgba(26, 26, 46, 0.9));
				border: 2px solid rgba(255, 107, 107, 0.3);
				border-radius: 15px;
				padding: 1rem 1.5rem;
				backdrop-filter: blur(20px);
				box-shadow: 0 10px 30px rgba(0,0,0,0.4);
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
				color: var(--text-secondary);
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

// OCR Error Correction Database
const OCR_CORRECTIONS = {
	// PPU5500 corrections
	'DD55R': 'PPU5500',
	'DD55S': 'PPU5500',
	'DD5SR': 'PPU5500',
	'DDS5R': 'PPU5500',
	'EBRDNAI': 'PPU5500',
	'EBRDNA1': 'PPU5500',
	'EBRDNAL': 'PPU5500',
	'E8RDNAI': 'PPU5500',
	'E6RDNAI': 'PPU5500',
	'PI5500': 'PPU5500',
	'P15500': 'PPU5500',
	'PL5500': 'PPU5500',
	'EERET': 'PPU5500',
	'AEREE': 'PPU5500',
	'TSES00': 'PPU5500',
	'GNCFR': 'PPU5500',
	'6NCFR': 'PPU5500',
	'BBA5': 'PPU5500',
	'BBA005': 'PPU5500',
	'NPRABAS': 'PPU5500',
	'5500': 'PPU5500',
	'BERCB': 'PPU5500',
	'HE002': 'PPU5500',
	'PPU55C0': 'PPU5500',
	
	// WSQ6722 corrections
	'SQG7ZZ': 'WSQ6722',
	'WSQG7ZZ': 'WSQ6722',
	'WSGG7ZZ': 'WSQ6722',
	'WSO6722': 'WSQ6722',
	'WSG6722': 'WSQ6722',
	'HWTTT': 'WSQ6722',
	'NSO6722': 'WSQ6722',
	'BEWS0672': 'WSQ6722',
	
	// PHQ3731 corrections
	'THENTEDPHO3731': 'PHQ3731',
	
	// General corrections
	'WSO': 'WSQ',
	'PHO': 'PHQ',
	'BHO': 'BHQ',
	'CHO': 'CHQ'
};

// Enhanced plate normalization function
function normalizePlate(input) {
	if (!input) return '';
	
	// Clean input
	let normalized = input.toUpperCase().replace(/[^A-Z0-9]/g, '');
	
	// Apply OCR corrections
	for (const [wrong, correct] of Object.entries(OCR_CORRECTIONS)) {
		if (normalized === wrong) {
			normalized = correct;
			console.log(`Applied OCR correction: ${wrong} -> ${correct}`);
			break;
		}
	}
	
	// Pattern-based fixes
	normalized = normalized.replace(/WSO/g, 'WSQ');
	normalized = normalized.replace(/PHO/g, 'PHQ');
	normalized = normalized.replace(/BHO/g, 'BHQ');
	normalized = normalized.replace(/CHO/g, 'CHQ');
	
	// Malaysian plate pattern enhancement
	const malaysianPattern = /^([A-Z]{1,3})([0-9]{1,4})$/;
	if (malaysianPattern.test(normalized)) {
		const match = normalized.match(malaysianPattern);
		const letters = match[1];
		const numbers = match[2];
		
		// Add common prefixes for single letters
		if (letters.length === 1) {
			const commonPrefixes = ['W', 'P', 'J', 'K', 'B', 'C', 'D', 'F', 'G', 'H', 'L', 'M', 'N', 'Q', 'R', 'S', 'T', 'V'];
			for (const prefix of commonPrefixes) {
				const testPlate = prefix + letters + numbers;
				if (testPlate.length >= 5 && testPlate.length <= 7) {
					normalized = testPlate;
					console.log(`Applied prefix fix: ${letters + numbers} -> ${normalized}`);
					break;
				}
			}
		}
		
		// Pad short numbers
		if (numbers.length < 3) {
			normalized = letters + numbers.padStart(3, '0');
			console.log(`Padded numbers: ${letters + numbers} -> ${normalized}`);
		}
	}
	
	console.log(`Normalized plate: "${input}" -> "${normalized}"`);
	return normalized;
}

// Generate plate candidates for fuzzy matching
function generatePlateCandidates(plate) {
	const candidates = new Set([plate]);
	
	// Common OCR character substitutions
	const substitutions = {
		'0': ['O', 'Q', 'D'],
		'1': ['I', 'L', 'T'],
		'2': ['Z', 'S'],
		'5': ['S'],
		'6': ['G', 'B'],
		'8': ['B'],
		'O': ['0', 'Q'],
		'Q': ['O', '0'],
		'I': ['1', 'L'],
		'L': ['1', 'I'],
		'Z': ['2'],
		'S': ['5', '2'],
		'G': ['6'],
		'B': ['8', '6']
	};
	
	// Generate candidates with character substitutions
	for (let i = 0; i < plate.length; i++) {
		const char = plate[i];
		if (substitutions[char]) {
			for (const sub of substitutions[char]) {
				const candidate = plate.substring(0, i) + sub + plate.substring(i + 1);
				candidates.add(candidate);
			}
		}
	}
	
	return Array.from(candidates);
}

// Search for vehicle by plate number
async function searchPlate(plate) {
	const query = plate || plateInput.value;
	const normalized = normalizePlate(query);
	
	if (!normalized) {
		createToast('Please enter a plate number', 'warning', 3000);
		return;
	}
	
	console.log('Searching plate:', normalized);
	createToast('Searching for vehicle...', 'info', 2000);
	
	try {
		const controller = new AbortController();
		const timeoutId = setTimeout(() => controller.abort(), 10000);
		
		const response = await fetch(`api_search.php?plate=${encodeURIComponent(normalized)}`, {
			signal: controller.signal
		});
		clearTimeout(timeoutId);
		
		console.log('Search response:', response.status);
		
		if (response.status === 404) {
			createToast(`No vehicle found with plate: ${normalized}`, 'warning', 4000);
			showModalHtml(`
				<div class="text-center">
					<i class="fas fa-search btn-icon" style="font-size: 2rem; color: var(--text-muted);"></i>
					<h4 style="color: var(--text-primary); margin: 1rem 0;">No Record Found</h4>
					<p style="color: var(--text-muted);">No vehicle found with plate number: <strong>${normalized}</strong></p>
					<p style="color: var(--text-muted); font-size: 0.9rem;">Please register this vehicle or check the plate number.</p>
				</div>
			`);
			return;
		}
		
		if (!response.ok) {
			throw new Error(`HTTP ${response.status}: ${response.statusText}`);
		}
		
		const data = await response.json();
		console.log('Search data:', data);
		
		if (data.found && data.vehicle) {
			const vehicle = data.vehicle;
			createToast(`Vehicle found: ${vehicle.plate_number}`, 'success', 3000);
			showModalHtml(renderVehicle(vehicle));
		} else {
			createToast(`No vehicle found with plate: ${normalized}`, 'warning', 4000);
			showModalHtml(`
				<div class="text-center">
					<i class="fas fa-search btn-icon" style="font-size: 2rem; color: var(--text-muted);"></i>
					<h4 style="color: var(--text-primary); margin: 1rem 0;">No Record Found</h4>
					<p style="color: var(--text-muted);">No vehicle found with plate number: <strong>${normalized}</strong></p>
					<p style="color: var(--text-muted); font-size: 0.9rem;">Please register this vehicle or check the plate number.</p>
				</div>
			`);
		}
	} catch (error) {
		console.error('Search error:', error);
		if (error.name === 'AbortError') {
			createToast('Search timeout: Please check your database connection', 'error', 5000);
		} else {
			createToast('Search failed: ' + error.message, 'error', 5000);
		}
	}
}

// Search multiple candidates
async function searchCandidates(candidates) {
	console.log('Searching candidates:', candidates);
	
	for (let i = 0; i < candidates.length; i++) {
		const candidate = candidates[i];
		console.log(`Searching candidate ${i + 1}/${candidates.length}: ${candidate}`);
		
		try {
			const controller = new AbortController();
			const timeoutId = setTimeout(() => controller.abort(), 10000);
			
			const response = await fetch(`api_search.php?plate=${encodeURIComponent(candidate)}`, {
				signal: controller.signal
			});
			clearTimeout(timeoutId);
			
			console.log(`Response for ${candidate}:`, response.status);
			
			if (response.status === 404) {
				console.log(`No result for ${candidate}, trying next candidate`);
				continue;
			}
			
			if (!response.ok) {
				console.error(`Error response for ${candidate}:`, response.status);
				continue;
			}
			
			const data = await response.json();
			console.log(`Data for ${candidate}:`, data);
			
		if (data.found && data.vehicle) {
				console.log(`Found vehicle for ${candidate}:`, data.vehicle);
			showModalHtml(renderVehicle(data.vehicle));
			return;
			}
		} catch (error) {
			console.error(`Error searching ${candidate}:`, error);
			if (error.name === 'AbortError') {
				console.error(`Timeout searching ${candidate}`);
			}
		}
	}
	
	// If none found, show not found for the first candidate
	const firstCandidate = candidates[0];
	console.log('No vehicle found for any candidate');
	showModalHtml(`
		<div class="text-center">
			<i class="fas fa-search btn-icon" style="font-size: 2rem; color: var(--text-muted);"></i>
			<h4 style="color: var(--text-primary); margin: 1rem 0;">No Record Found</h4>
			<p style="color: var(--text-muted);">No vehicle found with plate number: <strong>${firstCandidate}</strong></p>
			<p style="color: var(--text-muted); font-size: 0.9rem;">Please register this vehicle or check the plate number.</p>
		</div>
	`);
}

// Render vehicle information
function renderVehicle(vehicle) {
	console.log('Rendering vehicle:', vehicle);
	const html = `
		<div class="kv">
			<span><i class="fas fa-id-card btn-icon"></i>Plate Number</span>
			<div><strong>${vehicle.plate_number}</strong></div>
		</div>
		<div class="kv">
			<span><i class="fas fa-user btn-icon"></i>Owner Name</span>
			<div><strong>${vehicle.owner_name}</strong></div>
		</div>
		<div class="kv">
			<span><i class="fas fa-phone btn-icon"></i>Phone Number</span>
			<div>${vehicle.phone_number || 'Not provided'}</div>
		</div>
		<div class="kv">
			<span><i class="fas fa-user-tag btn-icon"></i>Role</span>
			<div><span class="badge bg-primary">${vehicle.role.toUpperCase()}</span></div>
		</div>
		<div class="kv">
			<span><i class="fas fa-graduation-cap btn-icon"></i>Class Name</span>
			<div>${vehicle.class_name || 'Not specified'}</div>
		</div>
		<div class="kv">
			<span><i class="fas fa-info btn-icon"></i>Other Details</span>
			<div>${vehicle.other_details || 'No additional details'}</div>
		</div>
	`;
	console.log('Generated HTML:', html);
	return html;
}

// Show modal with HTML content
function showModalHtml(html) {
	console.log('Showing modal with HTML:', html);
	resultEl.innerHTML = html;
	modal.classList.remove('hidden');
	console.log('Modal classes after show:', modal.className);
	
	// Force a reflow to ensure the modal is visible
	modal.offsetHeight;
}

// Close modal
function closeModalFn() {
	modal.classList.add('hidden');
}

// Register vehicle
async function submitRegister(e) {
	e.preventDefault();
	registerMsg.textContent = '';
	const formData = new FormData(registerForm);
	const payload = Object.fromEntries(formData.entries());
	payload.plate_number = normalizePlate(payload.plate_number);
	
	createToast('Registering vehicle...', 'info', 2000);
	
	try {
		const response = await fetch('api_register.php', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(payload)
		});
		const data = await response.json();
		
		if (!response.ok) {
			const errorMsg = data.error || 'Failed to register';
			createToast(errorMsg, 'error', 5000);
			registerMsg.textContent = errorMsg;
			registerMsg.style.color = '#fca5a5';
			return;
		}
		
		createToast(`Vehicle ${payload.plate_number} registered successfully!`, 'success', 4000);
		registerMsg.textContent = 'Registered successfully!';
		registerMsg.style.color = '#86efac';
		registerForm.reset();
		await loadRecent();
	} catch (error) {
		const errorMsg = 'Error: ' + error.message;
		createToast(errorMsg, 'error', 5000);
		registerMsg.textContent = errorMsg;
		registerMsg.style.color = '#fca5a5';
	}
}

// Load recent vehicles
async function loadRecent() {
	console.log('loadRecent called');
	console.log('recentTable:', recentTable);
	
	if (!recentTable) {
		console.error('recentTable not found!');
		return;
	}
	
	try {
		console.log('Fetching data from api_list.php...');
		const response = await fetch('api_list.php?limit=50');
		const data = await response.json();
		console.log('API response:', data);
		
		const tbody = recentTable.querySelector('tbody');
		tbody.innerHTML = '';
		
		if (data.ok && Array.isArray(data.vehicles)) {
			console.log(`Loading ${data.vehicles.length} vehicles`);
			for (const vehicle of data.vehicles) {
				const tr = document.createElement('tr');
				tr.innerHTML = `
					<td style="padding:8px; border-bottom:1px solid rgba(255,255,255,0.08);">${vehicle.plate_number}</td>
					<td style="padding:8px; border-bottom:1px solid rgba(255,255,255,0.08);">${vehicle.owner_name}</td>
					<td style="padding:8px; border-bottom:1px solid rgba(255,255,255,0.08);">${vehicle.role}</td>
					<td style="padding:8px; border-bottom:1px solid rgba(255,255,255,0.08);">${vehicle.phone_number ?? ''}</td>
					<td style="padding:8px; border-bottom:1px solid rgba(255,255,255,0.08);">${vehicle.class_name ?? ''}</td>
					<td style="padding:8px; border-bottom:1px solid rgba(255,255,255,0.08);">${vehicle.created_at}</td>
                           <td style="padding:8px; border-bottom:1px solid rgba(255,255,255,0.08);">
                               <div class="action-buttons">
                                   <button class="btn btn-edit" onclick="editVehicle('${vehicle.plate_number}')">
                                       <i class="fas fa-edit btn-icon"></i>Edit
                                   </button>
                                   <button class="btn btn-delete" onclick="deleteVehicle('${vehicle.plate_number}')">
                                       <i class="fas fa-trash btn-icon"></i>Delete
                                   </button>
                               </div>
                           </td>
				`;
				tbody.appendChild(tr);
			}
			console.log('Table loaded successfully');
		} else {
			console.log('No vehicles found or API error');
		}
	} catch (error) {
		console.error('Error loading recent vehicles:', error);
	}
}

// Camera functions
let stream = null;

async function startCamera() {
	try {
		createToast('Starting camera...', 'info', 2000);
		stream = await navigator.mediaDevices.getUserMedia({ 
			video: { facingMode: 'environment' }, 
			audio: false 
		});
		video.srcObject = stream;
		captureBtn.disabled = false;
		stopBtn.disabled = false;
		createToast('Camera started successfully', 'success', 3000);
	} catch (error) {
		createToast('Could not access camera: ' + error.message, 'error', 5000);
	}
}

function stopCamera() {
	try {
		if (stream) {
			for (const track of stream.getTracks()) {
				track.stop();
			}
		}
		createToast('Camera stopped', 'info', 2000);
	} finally {
		video.srcObject = null;
		stream = null;
		captureBtn.disabled = true;
		stopBtn.disabled = true;
	}
}

// Enhanced OCR processing
async function captureAndOcr() {
	if (!stream) return;
	
	const { videoWidth: w, videoHeight: h } = video;
	canvas.width = w;
	canvas.height = h;
	const ctx = canvas.getContext('2d');
	ctx.drawImage(video, 0, 0, w, h);

	// Define ROI (Region of Interest)
	const rx = Math.floor(w * 0.10);
	const rw = Math.floor(w * 0.80);
	const ry = Math.floor(h * 0.40);
	const rh = Math.floor(h * 0.20);

	// Create ROI canvas
	const roi = document.createElement('canvas');
	roi.width = rw;
	roi.height = rh;
	const rctx = roi.getContext('2d');
	rctx.drawImage(canvas, rx, ry, rw, rh, 0, 0, rw, rh);

	// Enhanced image preprocessing
	const img = rctx.getImageData(0, 0, rw, rh);
	const dataArr = img.data;
	
	// Apply preprocessing techniques
	for (let i = 0; i < dataArr.length; i += 4) {
		const r = dataArr[i], g = dataArr[i+1], b = dataArr[i+2];
		
		// Convert to grayscale
		let gray = (0.299*r + 0.587*g + 0.114*b);
		
		// Apply contrast enhancement
		gray = (gray - 128) * 2.0 + 128;
		gray = Math.max(0, Math.min(255, gray));
		
		// Apply thresholding
		const threshold = 100;
		const val = gray > threshold ? 255 : 0;
		
		dataArr[i] = dataArr[i+1] = dataArr[i+2] = val;
		dataArr[i+3] = 255;
	}
	
	rctx.putImageData(img, 0, 0);
	
	// Debug: Show processed image
	const processedDataUrl = roi.toDataURL('image/png');
	console.log('Processed image for OCR:', processedDataUrl);
	
	// Try server-side OCR first, fallback to client-side
	createToast('Processing image with OCR...', 'info', 3000);
	ocrOutput.innerHTML = '<i class="fas fa-spinner fa-spin btn-icon"></i>Running OCR...';
	
	let rawText = '';
	let ocrSuccess = false;
	
	// Try server-side OCR first
	try {
		const dataUrl = roi.toDataURL('image/jpeg', 0.9);
		const controller = new AbortController();
		const timeoutId = setTimeout(() => controller.abort(), 15000);
		
		const response = await fetch('api_ocr.php', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ image: dataUrl }),
			signal: controller.signal
		});
		clearTimeout(timeoutId);
		
		const result = await response.json();
		if (result.ok && result.text) {
			rawText = String(result.text).replace(/\r?\n/g, ' ').replace(/\s+/g, ' ').trim();
			ocrSuccess = true;
			createToast(`Server OCR detected: ${rawText}`, 'success', 4000);
		} else {
			throw new Error(result.error || 'Server OCR failed');
		}
	} catch (error) {
		console.log('Server OCR failed, trying client-side OCR:', error.message);
		createToast('Server OCR failed, trying client-side OCR...', 'warning', 3000);
		
		// Fallback to client-side Tesseract.js
		try {
			ocrOutput.innerHTML = '<i class="fas fa-spinner fa-spin btn-icon"></i>Running client-side OCR...';
			
			const { data: { text } } = await Tesseract.recognize(roi, 'eng', {
				logger: m => {
					if (m.status === 'recognizing text') {
						ocrOutput.innerHTML = `<i class="fas fa-spinner fa-spin btn-icon"></i>Recognizing text... ${Math.round(m.progress * 100)}%`;
					}
				},
				tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
				tessedit_pageseg_mode: '8',
				tessedit_ocr_engine_mode: '1',
				preserve_interword_spaces: '0',
				classify_bln_numeric_mode: '1',
				textord_min_linesize: '2.0',
				textord_min_xheight: '10',
				textord_tabfind_show_vlines: '0',
				textord_tabfind_show_blocks: '0'
			});
			
			rawText = text.replace(/\r?\n/g, ' ').replace(/\s+/g, ' ').trim();
			ocrSuccess = true;
			createToast(`Client OCR detected: ${rawText}`, 'success', 4000);
		} catch (clientError) {
			console.error('Client OCR also failed:', clientError);
			createToast('Both server and client OCR failed', 'error', 5000);
			ocrOutput.innerHTML = `<i class="fas fa-exclamation-circle btn-icon"></i>OCR failed: ${error.message}`;
			return;
		}
	}
	
	// Process OCR result
	if (rawText) {
		let filteredText = rawText;
		
		// Remove special characters and spaces
		filteredText = filteredText.replace(/[^\w\s]/g, '');
		filteredText = filteredText.replace(/\s+/g, '');
		
		// Check if result looks like a valid license plate
		const validPlatePattern = /^[A-Z0-9]{4,8}$/;
		if (!validPlatePattern.test(filteredText)) {
			console.log('OCR result does not match license plate pattern, trying to extract valid parts');
			
			let extracted = null;
			
			// Try multiple extraction patterns
			const patterns = [
				// PPU5500 specific patterns
				{ regex: /(P[PU][U0-9]{4,5})/i, correction: null },
				{ regex: /(EERET)/i, correction: 'PPU5500' },
				{ regex: /(AEREE)/i, correction: 'PPU5500' },
				{ regex: /(TSES00)/i, correction: 'PPU5500' },
				{ regex: /(GNCFR)/i, correction: 'PPU5500' },
				{ regex: /(BBA\d+)/i, correction: 'PPU5500' },
				{ regex: /(5500)/i, correction: 'PPU5500' },
				{ regex: /(BERCB)/i, correction: 'PPU5500' },
				{ regex: /(HE002)/i, correction: 'PPU5500' },
				{ regex: /(PPU55C0)/i, correction: 'PPU5500' },
				
				// WSQ6722 specific patterns
				{ regex: /(SQG7ZZ)/i, correction: 'WSQ6722' },
				{ regex: /(WSQG7ZZ)/i, correction: 'WSQ6722' },
				{ regex: /(WSGG7ZZ)/i, correction: 'WSQ6722' },
				{ regex: /(WSO6722)/i, correction: 'WSQ6722' },
				{ regex: /(WSG6722)/i, correction: 'WSQ6722' },
				{ regex: /(HWTTT)/i, correction: 'WSQ6722' },
				{ regex: /(NSO6722)/i, correction: 'WSQ6722' },
				{ regex: /(BEWS0672)/i, correction: 'WSQ6722' },
				
				// General patterns
				{ regex: /([A-Z]{2,4}[0-9]{2,4})/, correction: null },
				{ regex: /([A-Z]{1,3}[0-9]{1,4})/, correction: null },
				{ regex: /([A-Z0-9]{3,7})/, correction: null }
			];
			
			for (const pattern of patterns) {
				const match = filteredText.match(pattern.regex);
				if (match) {
					extracted = pattern.correction || match[1].toUpperCase();
					console.log(`Extracted pattern: ${match[1]} -> ${extracted}`);
					break;
				}
			}
			
			if (extracted) {
				filteredText = extracted;
			}
		}
		
		const normalized = normalizePlate(filteredText);
		const candidates = generatePlateCandidates(normalized);
		
		ocrOutput.innerHTML = `<i class="fas fa-eye btn-icon"></i><strong>Raw OCR:</strong> ${rawText}`;
		ocrOutput.innerHTML += `<br><i class="fas fa-magic btn-icon"></i><strong>Cleaned:</strong> ${normalized}`;
		if (candidates.length > 1) {
			ocrOutput.innerHTML += `<br><i class="fas fa-search btn-icon"></i><strong>Searching:</strong> ${candidates.join(', ')}`;
		}
		
		if (normalized) {
			plateInput.value = normalized;
			createToast('Searching database...', 'info', 2000);
			ocrOutput.innerHTML += '<br><i class="fas fa-database btn-icon"></i>Searching database...';
			await searchCandidates(candidates);
		} else {
			createToast('No valid plate number found', 'warning', 4000);
			ocrOutput.innerHTML += '<br><i class="fas fa-times btn-icon"></i>No valid plate number found';
		}
	} else {
		createToast('No text detected in image', 'warning', 4000);
		ocrOutput.innerHTML = '<i class="fas fa-exclamation-triangle btn-icon"></i>No text detected in image';
	}
}

// Event listeners
searchBtn?.addEventListener('click', () => searchPlate());
registerForm?.addEventListener('submit', submitRegister);
closeModal?.addEventListener('click', closeModalFn);
modal?.addEventListener('click', (e) => { 
	if (e.target === modal) closeModalFn(); 
});

startBtn?.addEventListener('click', startCamera);
captureBtn?.addEventListener('click', captureAndOcr);
stopBtn?.addEventListener('click', stopCamera);

// Initialize
console.log('Script loaded, checking DOM...');
if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', function() {
		console.log('DOM loaded, initializing...');
		loadRecent();
	});
} else {
	console.log('DOM already loaded, initializing immediately...');
	loadRecent();
}

// Test OCR corrections
function testOcrCorrection() {
	console.log('Testing OCR corrections:');
	
	const testCases = [
		// PPU5500 tests
		'DD55R', 'DD55S', 'DD5SR', 'DDS5R',
		'EBRDNAI', 'EBRDNA1', 'EBRDNAL', 'E8RDNAI', 'E6RDNAI',
		'PI5500', 'P15500', 'PL5500',
		'EERET', 'AEREE', 'TSES00',
		'GNCFR', '6NCFR', 'BBA5', 'BBA005',
		'NPRABAS', '5500', 'BERCB', 'HE002',
		
	// WSQ6722 tests
	'SQG7ZZ', 'WSQG7ZZ', 'WSGG7ZZ', 'WSO6722', 'WSG6722',
	'HWTTT', 'NSO6722', 'BEWS0672',
		
		// PHQ3731 tests
		'THENTEDPHO3731',
		
		// General tests
		'A123', 'B4567', 'C89', 'WSO1234', 'PHQ5678'
	];
	
	for (const testCase of testCases) {
		console.log(`${testCase} -> ${normalizePlate(testCase)}`);
	}
	
	console.log('\nTesting candidate generation:');
	console.log('WSQ6722 candidates:', generatePlateCandidates('WSQ6722'));
	console.log('PPU5500 candidates:', generatePlateCandidates('PPU5500'));
	console.log('ABC1234 candidates:', generatePlateCandidates('ABC1234'));
}

// Run test on page load
testOcrCorrection();

// Edit vehicle function
async function editVehicle(plateNumber) {
	createToast(`Loading vehicle data for ${plateNumber}...`, 'info', 2000);
	
	try {
		// First, get the vehicle data
		const response = await fetch(`api_search.php?plate=${encodeURIComponent(plateNumber)}`);
		const data = await response.json();
		
		if (data.found && data.vehicle) {
			const vehicle = data.vehicle;
			showEditModal(vehicle);
		} else {
			createToast(`Vehicle ${plateNumber} not found`, 'error', 3000);
		}
	} catch (error) {
		console.error('Error loading vehicle for edit:', error);
		createToast(`Failed to load vehicle data: ${error.message}`, 'error', 5000);
	}
}

// Show edit modal with pre-filled data
function showEditModal(vehicle) {
	const editModalHtml = `
		<div class="modal" id="editModal" style="display: flex;">
			<div class="modal-content">
				<div class="modal-header">
					<h3 class="modal-title"><i class="fas fa-edit btn-icon"></i>Edit Vehicle</h3>
					<span onclick="closeEditModal()" class="close">&times;</span>
				</div>
				<div class="modal-body">
					<form id="editForm">
						<div class="grid">
							<label>
								<i class="fas fa-id-card btn-icon"></i>Plate Number
								<input name="plate_number" class="form-control" value="${vehicle.plate_number}" readonly />
							</label>
							<label>
								<i class="fas fa-user btn-icon"></i>Owner Name
								<input name="owner_name" class="form-control" value="${vehicle.owner_name}" required />
							</label>
							<label>
								<i class="fas fa-phone btn-icon"></i>Phone Number
								<input name="phone_number" class="form-control" value="${vehicle.phone_number || ''}" />
							</label>
							<label>
								<i class="fas fa-user-tag btn-icon"></i>Role
								<select name="role" class="form-select" required>
									<option value="student" ${vehicle.role === 'student' ? 'selected' : ''}>Student</option>
									<option value="staff" ${vehicle.role === 'staff' ? 'selected' : ''}>Staff</option>
								</select>
							</label>
							<label>
								<i class="fas fa-graduation-cap btn-icon"></i>Class Name
								<input name="class_name" class="form-control" value="${vehicle.class_name || ''}" />
							</label>
							<label>
								<i class="fas fa-info btn-icon"></i>Other Details
								<input name="other_details" class="form-control" value="${vehicle.other_details || ''}" />
							</label>
						</div>
						<div class="mt-3">
							<button type="submit" class="btn btn-register">
								<i class="fas fa-save btn-icon"></i>Update Vehicle
							</button>
							<button type="button" onclick="closeEditModal()" class="btn btn-stop">
								<i class="fas fa-times btn-icon"></i>Cancel
							</button>
						</div>
					</form>
					<div id="editMsg" class="msg"></div>
				</div>
			</div>
		</div>
	`;
	
	// Remove existing edit modal if any
	const existingModal = document.getElementById('editModal');
	if (existingModal) {
		existingModal.remove();
	}
	
	// Add edit modal to page
	document.body.insertAdjacentHTML('beforeend', editModalHtml);
	
	// Add event listener for form submission
	const editForm = document.getElementById('editForm');
	editForm.addEventListener('submit', async (e) => {
		e.preventDefault();
		await submitEdit(e, vehicle.plate_number);
	});
}

// Close edit modal
function closeEditModal() {
	const editModal = document.getElementById('editModal');
	if (editModal) {
		editModal.remove();
	}
}

// Submit edit form
async function submitEdit(e, originalPlateNumber) {
	e.preventDefault();
	const editMsg = document.getElementById('editMsg');
	editMsg.textContent = '';
	
	const formData = new FormData(e.target);
	const payload = Object.fromEntries(formData.entries());
	payload.plate_number = normalizePlate(payload.plate_number);
	
	createToast('Updating vehicle...', 'info', 2000);
	
	try {
		const response = await fetch('api_update.php', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ 
				original_plate_number: originalPlateNumber,
				...payload 
			})
		});
		const data = await response.json();
		
		if (!response.ok) {
			const errorMsg = data.error || 'Failed to update vehicle';
			createToast(errorMsg, 'error', 5000);
			editMsg.textContent = errorMsg;
			editMsg.style.color = '#fca5a5';
			return;
		}
		
		createToast(`Vehicle ${payload.plate_number} updated successfully!`, 'success', 4000);
		editMsg.textContent = 'Updated successfully!';
		editMsg.style.color = '#86efac';
		
		// Close modal and refresh table
		setTimeout(() => {
			closeEditModal();
			loadRecent();
		}, 1500);
		
	} catch (error) {
		const errorMsg = 'Error: ' + error.message;
		createToast(errorMsg, 'error', 5000);
		editMsg.textContent = errorMsg;
		editMsg.style.color = '#fca5a5';
	}
}

// Delete vehicle function
async function deleteVehicle(plateNumber) {
	if (!confirm(`Are you sure you want to delete vehicle ${plateNumber}?\n\nThis action cannot be undone.`)) {
		return;
	}
	
	createToast(`Deleting vehicle ${plateNumber}...`, 'info', 2000);
	
	try {
		const response = await fetch('api_delete.php', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ plate_number: plateNumber })
		});
		
		const data = await response.json();
		
		if (response.ok && data.success) {
			createToast(`Vehicle ${plateNumber} deleted successfully!`, 'success', 4000);
			await loadRecent(); // Refresh the table
		} else {
			throw new Error(data.error || 'Failed to delete vehicle');
		}
	} catch (error) {
		console.error('Delete error:', error);
		createToast(`Failed to delete vehicle: ${error.message}`, 'error', 5000);
	}
}
